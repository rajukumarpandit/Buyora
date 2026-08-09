@extends('layouts.frontend')

@section('title', 'My Profile - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-end justify-between mb-8">
            <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 tracking-tight">My Profile</h1>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full lg:w-1/4">
                <x-user-sidebar />
            </div>

            <!-- Main Content -->
            <div class="w-full lg:w-3/4 space-y-8">
                
                @if(session('success'))
                    <div class="p-4 bg-green-50 border border-green-100 rounded-xl flex items-center gap-3 text-green-700 font-medium">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 bg-red-50 border border-red-100 rounded-xl text-red-700 font-medium">
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Profile Information -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Profile Information</h2>
                    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Avatar Upload -->
                            <div class="md:col-span-2 flex items-center gap-6 mb-2">
                                <div class="w-20 h-20 bg-gray-100 rounded-full overflow-hidden border border-gray-200">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-full h-full object-cover" id="avatar-preview">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-3xl font-bold uppercase" id="avatar-preview-fallback">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <img src="" alt="Avatar" class="w-full h-full object-cover hidden" id="avatar-preview">
                                    @endif
                                </div>
                                <div>
                                    <label for="avatar" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50 cursor-pointer transition-colors shadow-sm">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                        Change Picture
                                    </label>
                                    <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*" onchange="previewImage(this)">
                                    <p class="text-xs text-gray-500 mt-2 font-medium">JPG, GIF or PNG. Max size of 2MB.</p>
                                </div>
                            </div>

                            <div>
                                <label for="name" class="block text-sm font-bold text-gray-700 mb-1.5">Full Name</label>
                                <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none text-gray-900 font-medium">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-bold text-gray-700 mb-1.5">Email Address</label>
                                <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 font-medium cursor-not-allowed">
                                <p class="text-xs text-gray-400 mt-1">Email cannot be changed.</p>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-bold text-gray-700 mb-1.5">Phone Number</label>
                                <input type="tel" name="phone" id="phone" required value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none text-gray-900 font-medium">
                            </div>

                            <div>
                                <label for="gender" class="block text-sm font-bold text-gray-700 mb-1.5">Gender</label>
                                <select name="gender" id="gender" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none text-gray-900 font-medium appearance-none">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>

                            <div class="md:col-span-2 pt-2">
                                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-bold py-2.5 px-6 rounded-xl transition-colors shadow-sm hover:shadow-md">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Password Update -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Change Password</h2>
                    <form action="{{ route('user.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="current_password" class="block text-sm font-bold text-gray-700 mb-1.5">Current Password</label>
                                <input type="password" name="current_password" id="current_password" required class="w-full md:w-1/2 px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none text-gray-900 font-medium">
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-bold text-gray-700 mb-1.5">New Password</label>
                                <input type="password" name="password" id="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none text-gray-900 font-medium">
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1.5">Confirm New Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none text-gray-900 font-medium">
                            </div>

                            <div class="md:col-span-2 pt-2">
                                <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white font-bold py-2.5 px-6 rounded-xl transition-colors shadow-sm hover:shadow-md">
                                    Update Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('avatar-preview');
            var fallback = document.getElementById('avatar-preview-fallback');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if(fallback) fallback.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
