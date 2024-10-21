<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Laporan</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

   
    <section class="bg-white">
        <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Tambah Laporan</h2>
            <form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">

                    <div class="sm:col-span-2">
                        <label for="pelapor" class="block mb-2 text-sm font-medium text-gray-900">Pelapor</label>
                        <input type="text" name="pelapor" id="pelapor"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5"
                            placeholder="Pelapor" required="">
                    </div>

                    <div class="w-full">
                        <label for="terlapor" class="block mb-2 text-sm font-medium text-gray-900">Terlapor</label>
                        <input type="text"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5"
                            placeholder="Terlapor" name="terlapor" id="terlapor" required="">
                    </div>

                    <div>
                        <label for="kelas" class="block mb-2 text-sm font-medium text-gray-900">Kelas</label>
                        <select id="kelas" name="kelas"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option disabled="">--Pilih Kelas--</option>
                            <option value="X RPL">X RPL</option>
                            <option value="X DKV">X DKV</option>
                            <option value="X TKJ">X TKJ</option>
                            <option value="XI RPL-1">XI RPL-1</option>
                            <option value="XI RPL-2">XI RPL-2</option>
                            <option value="XI DKV">XI DKV</option>
                            <option value="XI TKJ">XI TKJ</option>
                            <option value="XII RPL">XII RPL</option>
                            <option value="XII DKV">XII DKV</option>
                            <option value="XII TKJ">XII TKJ</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="laporan" class="block mb-2 text-sm font-medium text-gray-900">Laporan</label>
                        <textarea id="laporan" rows="8"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            name="laporan" placeholder="Tambahkan Laporan"></textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-900" for="bukti">Upload Bukti</label>
                        <input
                            name="foto" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none"
                            id="foto" type="file">
                    </div>

                    

                </div>
                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-blue-700 rounded-lg focus:ring-4 focus:ring-blue-200 hover:bg-blue-800">
                    Tambah Data
                </button>

            </form>
        </div>
    </section>
</body>
</html>
