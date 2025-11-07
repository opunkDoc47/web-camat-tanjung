@extends('admin.layout')

@section('title', 'Ganti Password')

@section('header', 'Ganti Password')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.change-password.post') }}" method="POST" id="changePasswordForm">
        @csrf
        
        <div id="success-message" class="hidden bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <strong class="font-bold">Berhasil!</strong>
            </div>
            <span class="block sm:inline mt-1" id="success-text"></span>
        </div>
        
        <div id="error-message" class="hidden bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <strong class="font-bold">Error!</strong>
            </div>
            <span class="block sm:inline mt-1" id="error-text"></span>
        </div>
        
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong class="font-bold">Berhasil!</strong>
                </div>
                <span class="block sm:inline mt-1">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <strong class="font-bold">Error!</strong>
                </div>
                <span class="block sm:inline mt-1">{{ session('error') }}</span>
            </div>
        @endif

        <div class="mb-6">
            <label for="current_password" class="block text-gray-700 text-sm font-bold mb-2">Password Saat Ini</label>
            <input type="password" name="current_password" id="current_password" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                   required>
            <p class="text-red-500 text-xs italic mt-1 hidden" id="current_password_error"></p>
        </div>

        <div class="mb-6">
            <label for="new_password" class="block text-gray-700 text-sm font-bold mb-2">Password Baru</label>
            <input type="password" name="new_password" id="new_password" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                   required minlength="8">
            <p class="text-gray-500 text-xs italic mt-1">Minimal 8 karakter</p>
            <p class="text-red-500 text-xs italic mt-1 hidden" id="new_password_error"></p>
        </div>

        <div class="mb-6">
            <label for="new_password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password Baru</label>
            <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                   required>
            <p class="text-red-500 text-xs italic mt-1 hidden" id="new_password_confirmation_error"></p>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-primary">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-secondary text-white font-bold py-2 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300 ease-in-out transform hover:scale-105" id="submitBtn">
                <span class="spinner hidden mr-2">
                    <i class="fas fa-spinner fa-spin"></i>
                </span>
                <span class="btn-text">Ganti Password</span>
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Hide previous messages
    document.getElementById('success-message').classList.add('hidden');
    document.getElementById('error-message').classList.add('hidden');
    document.getElementById('current_password_error').classList.add('hidden');
    document.getElementById('new_password_error').classList.add('hidden');
    document.getElementById('new_password_confirmation_error').classList.add('hidden');
    
    // Show loading state
    const submitBtn = document.getElementById('submitBtn');
    const spinner = submitBtn.querySelector('.spinner');
    const btnText = submitBtn.querySelector('.btn-text');
    
    spinner.classList.remove('hidden');
    btnText.textContent = 'Memproses...';
    submitBtn.disabled = true;
    
    // Get form data
    const formData = new FormData(this);
    
    // Submit form via fetch
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        // Reset button state
        spinner.classList.add('hidden');
        btnText.textContent = 'Ganti Password';
        submitBtn.disabled = false;
        
        if (data.success) {
            // Show success message
            document.getElementById('success-text').textContent = data.message;
            document.getElementById('success-message').classList.remove('hidden');
            
            // Reset form
            document.getElementById('changePasswordForm').reset();
        } else {
            // Show error message
            if (data.message) {
                document.getElementById('error-text').textContent = data.message;
                document.getElementById('error-message').classList.remove('hidden');
            }
            
            // Show field errors
            if (data.errors) {
                for (const field in data.errors) {
                    if (document.getElementById(field + '_error')) {
                        document.getElementById(field + '_error').textContent = data.errors[field][0];
                        document.getElementById(field + '_error').classList.remove('hidden');
                    }
                }
            }
        }
    })
    .catch(error => {
        // Reset button state
        spinner.classList.add('hidden');
        btnText.textContent = 'Ganti Password';
        submitBtn.disabled = false;
        
        // Show error message
        document.getElementById('error-text').textContent = 'Terjadi kesalahan. Silakan coba lagi.';
        document.getElementById('error-message').classList.remove('hidden');
    });
});
</script>
@endsection