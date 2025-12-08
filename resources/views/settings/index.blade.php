@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
            <i class="fas fa-cog text-green-600 mr-3"></i>Pengaturan Akun
        </h1>
        <p class="text-gray-600 dark:text-gray-400">Kelola profil, keamanan, dan preferensi tampilan Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sticky top-20">
                <nav class="space-y-3">
                    <a href="#profile" class="settings-tab block px-4 py-2 rounded-lg bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 font-semibold transition" onclick="showTab('profile')">
                        <i class="fas fa-user mr-2"></i>Profil
                    </a>
                    <a href="#password" class="settings-tab block px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition" onclick="showTab('password')">
                        <i class="fas fa-lock mr-2"></i>Ganti Password
                    </a>
                    <a href="#theme" class="settings-tab block px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition" onclick="showTab('theme')">
                        <i class="fas fa-palette mr-2"></i>Tema Tampilan
                    </a>
                </nav>
            </div>
        </div>

        <!-- Content Area -->
        <div class="lg:col-span-2">
            <!-- Profile Tab -->
            <div id="profile" class="settings-content bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                    <i class="fas fa-user text-green-600 mr-2"></i>Informasi Profil
                </h2>

                <form action="{{ route('settings.updateProfile') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500" 
                               required>
                        @error('name')
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500" 
                               required>
                        @error('email')
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nomor Telepon
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" 
                               placeholder="081234567890"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500">
                        @error('phone')
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Alamat Lengkap
                        </label>
                        <textarea id="address" name="address" rows="4" 
                                  placeholder="Jl. Contoh No. 123, Kota, Provinsi"
                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-3 rounded-lg transition duration-200 transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>

            <!-- Password Tab -->
            <div id="password" class="settings-content hidden bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                    <i class="fas fa-lock text-green-600 mr-2"></i>Ganti Password
                </h2>

                <form action="{{ route('settings.updatePassword') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Password Saat Ini
                        </label>
                        <input type="password" id="current_password" name="current_password" 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500" 
                               required>
                        @error('current_password')
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Password Baru (minimal 8 karakter)
                        </label>
                        <input type="password" id="password" name="password" 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500" 
                               required>
                        @error('password')
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500" 
                               required>
                        @error('password_confirmation')
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Info Box -->
                    <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                        <p class="text-sm text-blue-700 dark:text-blue-300">
                            <i class="fas fa-info-circle mr-2"></i>Password harus minimal 8 karakter dan berisi kombinasi huruf, angka, dan simbol.
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-3 rounded-lg transition duration-200 transform hover:scale-105">
                        <i class="fas fa-lock mr-2"></i>Perbarui Password
                    </button>
                </form>
            </div>

            <!-- Theme Tab -->
            <div id="theme" class="settings-content hidden bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                    <i class="fas fa-palette text-green-600 mr-2"></i>Preferensi Tema
                </h2>

                <form action="{{ route('settings.updateTheme') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Theme Selection -->
                    <div class="space-y-4">
                        <!-- Light Theme -->
                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition {{ $user->theme_preference === 'light' ? 'border-green-500 bg-green-50 dark:bg-green-900' : 'border-gray-300 dark:border-gray-600 hover:border-gray-400' }}">
                            <input type="radio" name="theme_preference" value="light" {{ $user->theme_preference === 'light' ? 'checked' : '' }} 
                                   class="w-4 h-4 text-green-600 cursor-pointer">
                            <div class="ml-4">
                                <div class="flex items-center">
                                    <i class="fas fa-sun text-yellow-400 text-2xl mr-3"></i>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">Tema Terang</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Antarmuka berwarna cerah dan bersih</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Dark Theme -->
                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition {{ $user->theme_preference === 'dark' ? 'border-green-500 bg-green-50 dark:bg-green-900' : 'border-gray-300 dark:border-gray-600 hover:border-gray-400' }}">
                            <input type="radio" name="theme_preference" value="dark" {{ $user->theme_preference === 'dark' ? 'checked' : '' }} 
                                   class="w-4 h-4 text-green-600 cursor-pointer">
                            <div class="ml-4">
                                <div class="flex items-center">
                                    <i class="fas fa-moon text-indigo-400 text-2xl mr-3"></i>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">Tema Gelap</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Antarmuka gelap yang nyaman di mata</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Auto Theme -->
                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition {{ $user->theme_preference === 'auto' ? 'border-green-500 bg-green-50 dark:bg-green-900' : 'border-gray-300 dark:border-gray-600 hover:border-gray-400' }}">
                            <input type="radio" name="theme_preference" value="auto" {{ $user->theme_preference === 'auto' ? 'checked' : '' }} 
                                   class="w-4 h-4 text-green-600 cursor-pointer">
                            <div class="ml-4">
                                <div class="flex items-center">
                                    <i class="fas fa-circle-half-stroke text-gray-500 text-2xl mr-3"></i>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">Otomatis</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Ikuti preferensi sistem operasi Anda</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Info Box -->
                    <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                        <p class="text-sm text-blue-700 dark:text-blue-300">
                            <i class="fas fa-info-circle mr-2"></i>Tema gelap mengurangi kelelahan mata saat menggunakan aplikasi pada malam hari.
                        </p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-3 rounded-lg transition duration-200 transform hover:scale-105">
                        <i class="fas fa-check mr-2"></i>Simpan Preferensi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    event.preventDefault();
    
    // Hide all tabs
    document.querySelectorAll('.settings-content').forEach(el => el.classList.add('hidden'));
    
    // Remove active state from all tabs
    document.querySelectorAll('.settings-tab').forEach(el => {
        el.classList.remove('bg-green-100', 'dark:bg-green-900', 'text-green-700', 'dark:text-green-300', 'font-semibold');
        el.classList.add('text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-100', 'dark:hover:bg-gray-700');
    });
    
    // Show selected tab
    document.getElementById(tabName).classList.remove('hidden');
    
    // Add active state to clicked tab
    event.target.closest('.settings-tab').classList.remove('text-gray-700', 'dark:text-gray-300', 'hover:bg-gray-100', 'dark:hover:bg-gray-700');
    event.target.closest('.settings-tab').classList.add('bg-green-100', 'dark:bg-green-900', 'text-green-700', 'dark:text-green-300', 'font-semibold');
}
</script>
@endsection
