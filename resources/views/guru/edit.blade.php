<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

      <section class="bg-gray-100 dark:bg-gray-50 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <div class="bg-white dark:bg-gray-200 relative shadow-md sm:rounded-lg overflow-hidden">
                <section class="bg-white dark:bg-gray-100">
                    <div class="mx-auto max-w-4xl">

                        <h3 class="text-lg font-semibold text-gray-700 mb-6">Tindakan</h3>
                        <form action="{{ route('guru.update', $gurus->id) }}" method="POST" enctype="multipart/form-data">
                            @method('put')
                            @csrf
        
                            <div class="mb-6">
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="status">
                                    Status
                                </label>
                                <select id="status" name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-white leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="done" >Selesai</option>
                                    <option value="Sedang di tinjau">Sudah Di Tinjau</option>
                                </select>
                            </div>
        
                            <div class="flex justify-end space-x-4">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Kirim Tindakan
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </section>


</body>
</html>
  