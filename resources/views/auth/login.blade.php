@extends('auth.login_auth')

@section('content')
    <section id="login">
        <div class="container-xl">
            <div class="authentication-wrapper authentication-basic container-p-y">
                <div class="authentication-inner">
                    <!-- Login Form -->
                    <div class="card">
                        <div class="card-body">
                            <!-- Logo -->
                            <div class="app-brand justify-content-center">
                                <a href="index.html" class="app-brand-link gap-2">
                                    <img src="{{ asset('assets/logo/logo-hanamulia.png') }}" alt="" width="70">
                                </a>
                            </div>
                            <!-- /Logo -->
                            <h4 class="mb-2">Selamat Datang Ayah Bunda 👋</h4>
                            <p class="mb-4">Silahkan Login untuk melihat informasi pembayaran ananda.</p>

                            <!-- Menampilkan pesan error umum jika login gagal -->
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('login') }}" method="POST" novalidate>
                                @csrf
                                <!-- Input Email -->
                                <div class="form-group mb-3">
                                    <label for="email">Email</label>
                                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                        type="email" value="{{ old('email') }}" placeholder="Masukkan Email" required>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Input Password -->
                                <div class="mb-3 form-password-toggle">
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label" for="password">Password</label>
                                    </div>
                                    <div class="input-group input-group-merge">
                                        <input class="form-control @error('password') is-invalid @enderror" id="password"
                                            name="password" type="password" placeholder="············" required>
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Remember Me -->
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" id="rememberPasswordCheck" type="checkbox"
                                            name="remember">
                                        <label class="form-check-label" for="rememberPasswordCheck">Ingatkan Saya</label>
                                    </div>
                                </div>

                                <!-- Login Button -->
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary d-grid w-100">Login</button>
                                </div>
                            </form>

                            <div class="card-footer text-center">
                                <div class="small">
                                    <span>Jika ayah bunda belum memiliki akun, silahkan hubungi bendahara sekolah.<a
                                            href="https://wa.me/+6285311065944" target="blank" class="link-primary">
                                            <span>Klik Link WhatsApp ini</span></a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Login Form -->
                </div>
            </div>
        </div>
    </section>
@endsection