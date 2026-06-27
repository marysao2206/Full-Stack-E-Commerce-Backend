@extends('layouts.admin')

@section('title', 'Settings - ShopAdmin')
@section('page-title', 'Settings')
@section('breadcrumb', 'System Settings')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white/5 rounded-xl border border-white/5 p-5">
        <h3 class="font-semibold mb-4">General Settings</h3>
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Store Name</label>
                    <input type="text" name="store_name" value="Shopiyo" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Store Email</label>
                    <input type="email" name="store_email" value="hello@shopiyo.com" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]">
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Currency</label>
                    <select name="currency" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]">
                        <option value="USD" selected>USD ($)</option>
                        <option value="EUR">EUR (€)</option>
                        <option value="GBP">GBP (£)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-400 mb-1">Timezone</label>
                    <select name="timezone" class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none focus:border-[#6c5ce7]">
                        <option value="UTC">UTC</option>
                        <option value="America/New_York">America/New_York</option>
                        <option value="Europe/London">Europe/London</option>
                        <option value="Asia/Tokyo">Asia/Tokyo</option>
                    </select>
                </div>
                <button type="submit" class="w-full px-5 py-2.5 bg-gradient-to-r from-[#6c5ce7] to-[#a29bfe] rounded-lg text-white text-sm font-medium hover:shadow-lg transition">
                    <i class="fas fa-save mr-2"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection