@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-lg"
                    style="background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px); color: white; border-radius: 20px;">
                    <div class="card-header border-0 bg-transparent text-center pt-4">
                        <h2 class="fw-bold text-uppercase ls-1">
                            <i class="bi bi-gear-fill text-danger me-2"></i> Site <span class="text-danger">Settings</span>
                        </h2>
                        <p class="text-white-50">Configure global application parameters</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        @if(session('success'))
                            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4">
                                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('admin.settings.update') }}" method="POST">
                            @csrf
                            <div class="row g-4">
                                <!-- Site Name -->
                                <div class="col-12">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Site
                                        Title</label>
                                    <input type="text" name="site_title"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        value="{{ $settings['site_title'] ?? 'SOUND' }}"
                                        placeholder="e.g. SOUND - Entertainment Hub">
                                </div>

                                <!-- Contact Email -->
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Contact
                                        Email</label>
                                    <input type="email" name="contact_email"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        value="{{ $settings['contact_email'] ?? 'contact@sound.com' }}">
                                </div>

                                <!-- Contact Phone -->
                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Phone
                                        Number</label>
                                    <input type="text" name="contact_phone"
                                        class="form-control bg-black text-white border-secondary py-3"
                                        value="{{ $settings['contact_phone'] ?? '+1 234 567 890' }}">
                                </div>

                                <!-- Social Links -->
                                <div class="col-12 mt-5">
                                    <h5 class="text-danger text-uppercase ls-1 border-bottom border-dark pb-2 mb-4">Social
                                        Presence</h5>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Facebook
                                        URL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-black border-secondary text-white"><i
                                                class="bi bi-facebook"></i></span>
                                        <input type="url" name="facebook_url"
                                            class="form-control bg-black text-white border-secondary py-3"
                                            value="{{ $settings['facebook_url'] ?? '' }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-white-50 small text-uppercase fw-bold ls-1">Instagram
                                        URL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-black border-secondary text-white"><i
                                                class="bi bi-instagram"></i></span>
                                        <input type="url" name="instagram_url"
                                            class="form-control bg-black text-white border-secondary py-3"
                                            value="{{ $settings['instagram_url'] ?? '' }}">
                                    </div>
                                </div>

                                <!-- Maintenance Mode -->
                                <div class="col-12 mt-4">
                                    <div class="form-check form-switch p-3 rounded bg-black border border-dark">
                                        <input class="form-check-input ms-0 me-3" type="checkbox" name="maintenance_mode"
                                            value="1" id="maintenanceMode" {{ isset($settings['maintenance_mode']) && $settings['maintenance_mode'] == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label text-white fw-bold" for="maintenanceMode">
                                            Enable Maintenance Mode
                                        </label>
                                        <p class="text-white-50 small mb-0 mt-2 ms-5">When enabled, the public site will
                                            show a "Coming Soon" page.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 text-center">
                                <button type="submit"
                                    class="btn btn-danger btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg ls-1">
                                    <i class="bi bi-save me-2"></i> SAVE ALL SETTINGS
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection