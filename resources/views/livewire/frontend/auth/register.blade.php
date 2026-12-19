<div class="login_register_wrap section auth-page">
    @include('livewire.frontend.auth.partials.scene')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9 col-sm-11">
                <div class="login_wrap auth-compact">
                    <div class="auth-card-body">
                        <div class="auth-head">
                            <div class="auth-badge"><i class="fas fa-user-plus"></i></div>
                            <h2>Create Account</h2>
                            <p>Create your account and start shopping</p>
                            @error('otp_error')
                            <div class="alert alert-danger py-1 border-0 small mt-2 mb-0">{{ $message }}</div>
                            @enderror
                        </div>

                        <form wire:submit.prevent="register">
                            <div class="row auth-grid">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model.defer="name" placeholder="Enter your name">
                                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" wire:model.defer="phone" placeholder="e.g. 017XXXXXXXX" autocomplete="new-phone">
                                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Password</label>
                                        <div class="password-wrapper" x-data="{ show: false }">
                                    <input :type="show ? 'text' : 'password'" class="form-control @error('password') is-invalid @enderror" wire:model.defer="password" placeholder="Minimum 6 characters" autocomplete="new-password">
                                    <button type="button" class="password-toggle" @click="show = !show" :aria-label="show ? 'Hide password' : 'Show password'" tabindex="-1">
                                        <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Reference Code <span class="text-muted">(optional)</span></label>
                                        <input type="text" class="form-control @error('ref_code') is-invalid @enderror" wire:model.defer="ref_code" placeholder="Enter code if any">
                                        @error('ref_code') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="auth-row">
                                <div class="custome-checkbox">
                                    <input class="form-check-input" type="checkbox" wire:model="agree" id="exampleCheckbox2">
                                    <label class="form-check-label" for="exampleCheckbox2">
                                        <span class="text-muted">I agree to the <a href="{{ route('terms') }}" target="_blank" class="auth-link">Terms &amp; Policy</a></span>
                                    </label>
                                </div>
                            </div>
                            @error('agree') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

                            <button type="submit" class="btn btn-login btn-block text-white w-100">
                                <span wire:loading.remove wire:target="register">Create Account <i class="ti-user ms-2"></i></span>
                                <span wire:loading wire:target="register">
                                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...
                                </span>
                            </button>
                        </form>

                        <div class="auth-foot">
                            <span class="text-muted">Already have an account?</span>
                            <a href="{{ route('login')}}" wire:navigate class="auth-link">Login now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
