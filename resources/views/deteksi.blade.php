<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skinalyze - Deteksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-sky-50">
    @include('navbar')

    <main class="container mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Mulai Deteksi Kulit</h1>
        <p class="text-gray-600 mb-6">
            Upload foto kulit Anda untuk mendapatkan analisis otomatis dari sistem AI Skinalyze.
        </p>

        <!-- Form upload -->
        <form action="{{ route('deteksi.process') }}" method="POST" enctype="multipart/form-data" class="glass p-6 rounded-2xl shadow-lg">
            @csrf
            <label class="block mb-4">
                <span class="text-gray-700 font-medium">Upload Foto</span>
                <input type="file" name="image" accept="image/*" required
                       class="mt-2 block w-full text-sm text-gray-600 border border-gray-300 rounded-lg cursor-pointer bg-white p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </label>

            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Proses Deteksi
            </button>
        </form>
    </main>
</body>
</html>
