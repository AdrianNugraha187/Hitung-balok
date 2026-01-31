<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
    <title>Sign In</title>
  </head>
  <body class="bg-gray-100">
    <!-- Container untuk center -->
    <div class="flex items-center justify-center min-h-screen">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
      <form action="{{route('register.post')}}" method="POST" class="bg-white rounded-lg shadow-xl text-sm text-gray-500 border border-gray-200 p-8 py-12 w-80 sm:w-[352px]">
          @csrf
          <p class="text-2xl font-medium text-center">
              <span class="text-indigo-500">Sign</span> In
          </p>

          <div class="mt-4">
              <label class="block">Name</label>
              <input name="name" type="text" placeholder="Nama" required
                  class="border border-gray-200 rounded w-full p-2 mt-1 outline-indigo-500">
          </div>

          <div class="mt-4">
              <label class="block">Email</label>
              <input name="email" type="email" placeholder="Email" required
                  class="border border-gray-200 rounded w-full p-2 mt-1 outline-indigo-500">
          </div>

          <div class="mt-4">
              <label class="block">Role</label>
              <select name="role" type="text" placeholder="Role" required
                  class="border border-gray-200 rounded w-full p-2 mt-1 outline-indigo-500">
                      <option value="">Select Role</option>
                      <option value="guru">guru</option>
                        <option value="siswa">siswa</option>
                        <option value="lainnya">lainnya</option>
                  </select>
          </div>

          <div class="mt-4">
              <label class="block">Sekolah</label>
              <input name="school" type="text" placeholder="Sekolah" required
                  class="border border-gray-200 rounded w-full p-2 mt-1 outline-indigo-500">
          </div>

          <div class="mt-4">
              <label class="block">Password</label>
              <input name="password" type="password" placeholder="Password" required
                  class="border border-gray-200 rounded w-full p-2 mt-1 outline-indigo-500">
          </div>

          <div class="mt-4">
              <label class="block">Konfirmasi Password</label>
              <input name="password_confirmation" type="password" placeholder="Password" required
                  class="border border-gray-200 rounded w-full p-2 mt-1 outline-indigo-500">
          </div>



          <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 transition-all text-white w-full py-2 rounded-md mt-4 cursor-pointer">
              register
          </button>
      </form>
    </div>
  </body>
</html>
