<x-admin-layout>
    <x-slot name="header">Profile</x-slot>

    <div style="max-width: 700px; display: flex; flex-direction: column; gap: 24px;">

        {{-- Profile Information --}}
        <div style="background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <h3 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">Profile Information</h3>
            <p style="font-size: 13px; color: #6b7280; margin: 0 0 20px;">Update your account's profile information and
                email address.</p>

            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form>

            <form method="post" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('patch')

                {{-- Name --}}
                <div style="margin-bottom: 16px;">
                    <label for="name"
                        style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus
                        style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                        onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'">
                    @error('name')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div style="margin-bottom: 16px;">
                    <label for="email"
                        style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                        style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                        onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'">
                    @error('email')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                    @enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                        <div style="margin-top: 8px;">
                            <p style="font-size: 13px; color: #4b5563;">
                                Your email address is unverified.
                                <button form="send-verification"
                                    style="background: none; border: none; color: #d32f2f; text-decoration: underline; cursor: pointer; font-size: 13px;">
                                    Click here to re-send the verification email.
                                </button>
                            </p>
                            @if (session('status') === 'verification-link-sent')
                                <p style="font-size: 13px; color: #059669; margin-top: 4px;">A new verification link has been
                                    sent to your email address.</p>
                            @endif
                        </div>
                    @endif
                </div>

                <div style="display: flex; align-items: center; gap: 12px;">
                    <button type="submit"
                        style="padding: 10px 24px; background: #d32f2f; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                        onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
                        Save
                    </button>
                    @if (session('status') === 'profile-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                            style="font-size: 13px; color: #059669; margin: 0;">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        {{-- Update Password --}}
        <div style="background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
            <h3 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">Update Password</h3>
            <p style="font-size: 13px; color: #6b7280; margin: 0 0 20px;">Ensure your account is using a long, random
                password to stay secure.</p>

            <form method="post" action="{{ route('admin.password.update') }}">
                @csrf
                @method('put')

                {{-- Current Password --}}
                <div style="margin-bottom: 16px;" x-data="{ show: false }">
                    <label for="update_password_current_password"
                        style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Current
                        Password</label>
                    <div style="position: relative;">
                        <input id="update_password_current_password" name="current_password"
                            x-bind:type="show ? 'text' : 'password'"
                            style="width: 100%; padding: 10px 14px; padding-right: 42px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                            autocomplete="current-password">
                        <button type="button" @click="show = !show"
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #9ca3af; padding: 4px;">
                            <svg x-show="!show" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                style="width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                style="width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.04m5.753-1.441A3 3 0 0112 9a3 3 0 013 3 3 3 0 01-.175 1.01M9.88 9.88l4.24 4.24M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('updatePassword.current_password', 'updatePassword')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- New Password --}}
                <div style="margin-bottom: 16px;" x-data="{ show: false }">
                    <label for="update_password_password"
                        style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">New
                        Password</label>
                    <div style="position: relative;">
                        <input id="update_password_password" name="password" x-bind:type="show ? 'text' : 'password'"
                            style="width: 100%; padding: 10px 14px; padding-right: 42px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                            autocomplete="new-password">
                        <button type="button" @click="show = !show"
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #9ca3af; padding: 4px;">
                            <svg x-show="!show" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                style="width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                style="width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.04m5.753-1.441A3 3 0 0112 9a3 3 0 013 3 3 3 0 01-.175 1.01M9.88 9.88l4.24 4.24M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('updatePassword.password', 'updatePassword')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div style="margin-bottom: 16px;" x-data="{ show: false }">
                    <label for="update_password_password_confirmation"
                        style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Confirm
                        Password</label>
                    <div style="position: relative;">
                        <input id="update_password_password_confirmation" name="password_confirmation"
                            x-bind:type="show ? 'text' : 'password'"
                            style="width: 100%; padding: 10px 14px; padding-right: 42px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                            autocomplete="new-password">
                        <button type="button" @click="show = !show"
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #9ca3af; padding: 4px;">
                            <svg x-show="!show" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                style="width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                style="width: 20px; height: 20px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.04m5.753-1.441A3 3 0 0112 9a3 3 0 013 3 3 3 0 01-.175 1.01M9.88 9.88l4.24 4.24M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('updatePassword.password_confirmation', 'updatePassword')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: flex; align-items: center; gap: 12px;">
                    <button type="submit"
                        style="padding: 10px 24px; background: #d32f2f; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                        onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
                        Save
                    </button>
                    @if (session('status') === 'password-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                            style="font-size: 13px; color: #059669; margin: 0;">Saved.</p>
                    @endif
                </div>
            </form>
        </div>

        {{-- Delete Account --}}
        <div style="background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);"
            x-data="{ showDeleteModal: false }">
            <h3 style="font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px;">Delete Account</h3>
            <p style="font-size: 13px; color: #6b7280; margin: 0 0 16px;">Once your account is deleted, all of its
                resources and data will be permanently deleted.</p>

            <button @click="showDeleteModal = true"
                style="padding: 10px 20px; background: #dc2626; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                Delete Account
            </button>

            {{-- Delete Confirmation Modal --}}
            <div x-show="showDeleteModal" x-cloak
                style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999;"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                <div @click="showDeleteModal = false"
                    style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>

                <div
                    style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; border-radius: 16px; padding: 28px; width: 480px; max-width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.15); z-index: 10000;">
                    <form method="post" action="{{ route('admin.profile.destroy') }}">
                        @csrf
                        @method('delete')

                        <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0 0 8px;">Are you sure you
                            want to delete your account?</h3>
                        <p style="font-size: 13px; color: #6b7280; margin: 0 0 20px;">Once deleted, all resources and
                            data will be permanently removed. Please enter your password to confirm.</p>

                        <div style="margin-bottom: 20px;" x-data="{ show: false }">
                            <label for="delete_password"
                                style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Password</label>
                            <div style="position: relative;">
                                <input id="delete_password" name="password" x-bind:type="show ? 'text' : 'password'"
                                    placeholder="Enter your password"
                                    style="width: 100%; padding: 10px 14px; padding-right: 42px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                                    onfocus="this.style.borderColor='#d32f2f'"
                                    onblur="this.style.borderColor='#d1d5db'">
                                <button type="button" @click="show = !show"
                                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #9ca3af; padding: 4px;">
                                    <svg x-show="!show" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        style="width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="show" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        style="width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.04m5.753-1.441A3 3 0 0112 9a3 3 0 013 3 3 3 0 01-.175 1.01M9.88 9.88l4.24 4.24M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                            @error('password', 'userDeletion')
                                <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="display: flex; gap: 10px; justify-content: flex-end;">
                            <button type="button" @click="showDeleteModal = false"
                                style="padding: 10px 24px; background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;"
                                onmouseover="this.style.background='#e5e7eb'"
                                onmouseout="this.style.background='#f3f4f6'">
                                Cancel
                            </button>
                            <button type="submit"
                                style="padding: 10px 24px; background: #dc2626; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                                onmouseover="this.style.background='#b91c1c'"
                                onmouseout="this.style.background='#dc2626'">
                                Delete Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>