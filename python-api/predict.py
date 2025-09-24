import torch
import torchvision.models as models
from torchvision import transforms
from PIL import Image
import json
from flask import Flask, request, jsonify
import io
import torch.nn as nn

# --------------------------------------------------------------------------
# 1. Inisialisasi Aplikasi Flask & Memuat Model PyTorch
# --------------------------------------------------------------------------
app = Flask(__name__)

# Muat nama-nama kelas dari file JSON
try:
    with open('class_names.json') as f:
        class_names = json.load(f)
    print(f"Berhasil memuat {len(class_names)} nama kelas.")
except Exception as e:
    print(f"Error saat memuat class_names.json: {e}")
    class_names = []

# Fungsi untuk memuat model
def load_model(model_path, num_classes):
    try:
        # Muat arsitektur ResNet18 yang sudah dilatih sebelumnya
        model = models.resnet18(weights=None) # Tidak menggunakan bobot pre-trained dari ImageNet

        # Ganti layer klasifikasi terakhir agar sesuai dengan jumlah kelas Anda (22)
        num_ftrs = model.fc.in_features
        model.fc = nn.Linear(num_ftrs, num_classes)

        # Muat bobot yang sudah Anda latih dari file .pth
        # map_location='cpu' memastikan model berjalan di CPU
        model.load_state_dict(torch.load(model_path, map_location=torch.device('cpu')))

        # Atur model ke mode evaluasi (penting untuk inferensi)
        model.eval()

        print(f"Model PyTorch '{model_path}' berhasil dimuat dan dikonfigurasi untuk {num_classes} kelas.")
        return model
    except Exception as e:
        print(f"Error kritis saat memuat model PyTorch: {e}")
        return None

# Muat model saat server pertama kali dijalankan
model = load_model("resnet18_skin.pth", len(class_names))

# Definisikan pipeline transformasi gambar agar sesuai dengan cara model dilatih
preprocess = transforms.Compose([
    transforms.Resize(256),
    transforms.CenterCrop(224),
    transforms.ToTensor(),
    transforms.Normalize(mean=[0.485, 0.456, 0.406], std=[0.229, 0.224, 0.225]),
])

# --------------------------------------------------------------------------
# 2. Definisikan Endpoint API untuk Prediksi
# --------------------------------------------------------------------------
@app.route('/predict', methods=['POST'])
def predict():
    if not model:
        return jsonify({'error': 'Model tidak berhasil dimuat, periksa log server.'}), 500

    if 'image' not in request.files:
        return jsonify({'error': 'Tidak ada file gambar yang dikirim'}), 400

    try:
        file = request.files['image']
        img_bytes = file.read()
        image = Image.open(io.BytesIO(img_bytes)).convert('RGB')

        # Lakukan pra-pemrosesan pada gambar
        input_tensor = preprocess(image)
        input_batch = input_tensor.unsqueeze(0) # Buat batch mini berisi satu gambar

        # Lakukan prediksi dengan PyTorch
        with torch.no_grad(): # Nonaktifkan perhitungan gradien
            output = model(input_batch)

        # Terapkan Softmax untuk mendapatkan probabilitas
        probabilities = torch.nn.functional.softmax(output[0], dim=0)

        # Dapatkan kelas dengan probabilitas tertinggi
        predicted_index = probabilities.argmax().item()
        confidence_score = probabilities[predicted_index].item()

        # Pastikan indeks valid
        if predicted_index >= len(class_names):
             return jsonify({'error': f'Indeks prediksi ({predicted_index}) di luar jangkauan.'}), 500

        predicted_class = class_names[predicted_index]

        result = {
            'prediction': predicted_class,
            'confidence': f"{confidence_score:.2%}"
        }

        return jsonify(result)

    except Exception as e:
        print(f"Error saat inferensi: {e}")
        return jsonify({'error': 'Terjadi kesalahan saat melakukan prediksi.'}), 500

# --------------------------------------------------------------------------
# 3. Jalankan Server Flask
# --------------------------------------------------------------------------
if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)

