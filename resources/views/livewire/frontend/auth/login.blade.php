<div class="login_register_wrap section auth-page">
    @include('livewire.frontend.auth.partials.scene')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">
                <div class="login_wrap auth-compact">
                    <div class="auth-card-body">
                        <div class="auth-head">
                            <div class="auth-badge"><i class="fas fa-user-lock"></i></div>
                            <h2>Welcome Back</h2>
                            <p>Log in to your account</p>
                            @error('otp_error')
                            <div class="alert alert-danger py-1 border-0 small mt-2 mb-0">{{ $message }}</div>
                            @enderror
                        </div>

                        <form wire:submit.prevent="login">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" wire:model="phone" placeholder="e.g. 017XXXXXXXX">
                                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <div class="password-wrapper" x-data="{ show: false }">
                                    <input :type="show ? 'text' : 'password'" class="form-control @error('password') is-invalid @enderror" wire:model="password" placeholder="••••••••">
                                    <button type="button" class="password-toggle" @click="show = !show" :aria-label="show ? 'Hide password' : 'Show password'" tabindex="-1">
                                        <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="auth-row">
                                <div class="custome-checkbox">
                                    <input class="form-check-input" type="checkbox" wire:model="remember" id="exampleCheckbox1">
                                    <label class="form-check-label" for="exampleCheckbox1"><span class="text-muted">Remember me</span></label>
                                </div>
                                <a href="{{ route('forgot.password')}}" wire:navigate class="auth-link">Forgot password?</a>
                            </div>

                            <button type="submit" class="btn btn-login btn-block text-white w-100">
                                <span wire:loading.remove wire:target="login">Log in <i class="ti-arrow-right ms-2"></i></span>
                                <span wire:loading wire:target="login">
                                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Checking...
                                </span>
                            </button>
                        </form>

                        <div class="auth-foot">
                            <span class="text-muted">New here?</span>
                            <a href="{{ route('register')}}" wire:navigate class="auth-link">Create an account</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
