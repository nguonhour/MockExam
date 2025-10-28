<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
  public LoginForm $form;

  /**
   * Handle an incoming authentication request.
   */
  public function login(): void
  {
    $this->validate();
    try {
      $this->form->authenticate();

      Session::regenerate();

      $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    } catch (\Illuminate\Validation\ValidationException $e) {
      // Emit an event to keep modal open
      $this->dispatch('validation-error');
      throw $e; // Handle validation exception
    }
  }
}; ?>
<div>
  <x-auth-session-status class="mb-4" :status="session('status')" />
  <!-- Main modal -->
  <div id="authentication-modal" tabindex="-1" aria-hidden="true"
    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
      <!-- Modal content -->
      <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
        <!-- Modal header -->
        <div
          class="relative flex items-center justify-center p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
          <!-- Session Status -->
          <x-application-logo class="h-20 ms-36" />
          <button type="button"
            class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
            data-modal-hide="authentication-modal">
            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
            </svg>
            <span class="sr-only">Close modal</span>
          </button>
        </div>
        <!-- Modal body -->
        <div class="p-4 md:p-5">
          <form wire:submit="login">
            <!-- Email Address -->
            <div>
              <x-input-label for="email" :value="__('Email')" class="dark:text-gray-300" />
              <x-text-input wire:model="form.email" id="email"
                class="block mt-1 w-full dark:bg-gray-600 dark:text-gray-300" type="email" name="email" required
                autofocus autocomplete="username" />
              <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
              <x-input-label for="password" :value="__('Password')" class="dark:text-gray-300" />

              <x-text-input wire:model="form.password" id="password"
                class="block mt-1 w-full dark:bg-gray-600 dark:text-gray-300" type="password" name="password" required
                autocomplete="current-password" />

              <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
              <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox"
                  class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember" />
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-300">{{ __('Remember me') }}</span>
              </label>
            </div>

            <div class="flex items-center justify-between mt-4">
              @if (Route::has('password.request'))
                <a class="underline text-sm dark:text-gray-300 text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                  href="{{ route('password.request') }}" wire:navigate>
                  {{ __('Forgot your password?') }}
                </a>
              @endif

              <x-primary-button class="ms-3 px-4 py-2">
                {{ __('Log in') }}
              </x-primary-button>
            </div>


            {{-- Header --}}
            <div class="mb-2 mt-3 text-center">
              {{-- <h1 class="text-2xl font-semibold">Create your account</h1> --}}
              <p class="text-sm text-gray-500 mt-1">Join us in a few easy steps</p>
            </div>
            {{-- Social sign up --}}
            <div class="grid grid-cols-1 gap-3">
              <button type="button"
                class="w-full inline-flex items-center justify-center gap-2 border rounded-xl px-4 py-2 text-sm hover:bg-gray-50">
                {{-- Google icon --}}
                <svg class="w-4 h-4" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                  <path fill="#FFC107"
                    d="M43.6 20.5H42V20H24v8h11.3A12 12 0 0112 24 12 12 0 0124 12c3.06 0 5.85 1.16 7.98 3.05l5.66-5.66C34 5.24 29.27 3 24 3 12.96 3 4 11.96 4 23s8.96 20 20 20 20-8.96 20-20c0-1.29-.13-2.55-.4-3.75z" />
                  <path fill="#FF3D00"
                    d="M6.3 14.7l6.57 4.82A12 12 0 0124 12c3.06 0 5.85 1.16 7.98 3.05l5.66-5.66C34 5.24 29.27 3 24 3 16.44 3 9.9 7.25 6.3 14.7z" />
                  <path fill="#4CAF50"
                    d="M24 43c5.16 0 9.86-1.97 13.4-5.2l-6.19-5.24A12 12 0 0112 24H4c0 11.04 8.96 19 20 19z" />
                  <path fill="#1976D2"
                    d="M43.6 20.5H42V20H24v8h11.3a12.03 12.03 0 01-4.5 5.56l6.19 5.24C39.25 36.57 44 31.33 44 24c0-1.29-.13-2.55-.4-3.75z" />
                </svg>
                <a href="/auth/google">
                  Sign up with Google
                </a>
              </button>

              <button type="button"
                class="w-full inline-flex items-center justify-center gap-2 border rounded-xl px-4 py-2 text-sm hover:bg-gray-50">
                {{-- GitHub icon --}}
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M12 .5a12 12 0 00-3.79 23.4c.6.11.82-.26.82-.58v-2.03c-3.34.73-4.04-1.61-4.04-1.61-.55-1.4-1.35-1.77-1.35-1.77-1.1-.76.08-.74.08-.74 1.22.09 1.86 1.25 1.86 1.25 1.08 1.85 2.83 1.32 3.52 1.01.11-.79.42-1.32.77-1.62-2.66-.3-5.46-1.33-5.46-5.9 0-1.3.46-2.36 1.22-3.19-.12-.3-.53-1.52.12-3.17 0 0 1-.32 3.3 1.22a11.5 11.5 0 016 0c2.3-1.54 3.29-1.22 3.29-1.22.65 1.65.24 2.87.12 3.17.76.83 1.22 1.9 1.22 3.19 0 4.58-2.8 5.6-5.47 5.9.43.37.81 1.1.81 2.22v3.29c0 .32.22.7.83.58A12 12 0 0012 .5z" />
                </svg>
                <a href="/auth/github">
                  Sign up with GitHub
                </a>
              </button>

              <button type="button"
                class="w-full inline-flex items-center justify-center gap-2 border rounded-xl px-4 py-2 text-sm hover:bg-gray-50">
                {{-- Phone icon --}}
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                  <path fill-rule="evenodd"
                    d="M2 3a1 1 0 011-1h2.5a1 1 0 011 .8l.5 2.5a1 1 0 01-.3.9l-1.2 1.2a12.3 12.3 0 005.6 5.6l1.2-1.2a1 1 0 01.9-.3l2.5.5a1 1 0 01.8 1V17a1 1 0 01-1 1H15c-7.2 0-13-5.8-13-13V3z"
                    clip-rule="evenodd" />
                </svg>
                <a href="{{ route('phone.register') }}">
                  Sign up with Phone
                </a>
              </button>

            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Keep modal open when there are validation errors
  document.addEventListener('livewire:update', function () {
    setTimeout(function () {
      // Check if there are any validation errors
      const errorElements = document.querySelectorAll('[class*="text-red"], .text-red-600, .text-red-500, .text-red-400');
      const modal = document.getElementById('authentication-modal');

      if (errorElements.length > 0 && modal) {
        // Keep the modal open if there are errors
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        modal.style.display = 'flex';

        // Also ensure the modal backdrop is visible
        const backdrop = document.querySelector('[data-modal-backdrop]');
        if (backdrop) {
          backdrop.style.display = 'block';
        }
      }
    }, 100); // Small delay to ensure DOM is updated
  });

  // Handle form submission errors
  document.addEventListener('livewire:init', function () {
    Livewire.on('validation-error', function () {
      setTimeout(function () {
        const modal = document.getElementById('authentication-modal');
        if (modal) {
          modal.classList.remove('hidden');
          modal.setAttribute('aria-hidden', 'false');
          modal.style.display = 'flex';
        }
      }, 50);
    });
  });

  // Prevent modal from closing on form submission if there are errors
  document.addEventListener('submit', function (e) {
    if (e.target.getAttribute('wire:submit') === 'login') {
      setTimeout(function () {
        const errorElements = document.querySelectorAll('[class*="text-red"], .text-red-600, .text-red-500');
        const modal = document.getElementById('authentication-modal');

        if (errorElements.length > 0 && modal) {
          modal.classList.remove('hidden');
          modal.setAttribute('aria-hidden', 'false');
          modal.style.display = 'flex';
        }
      }, 200);
    }
  });
</script>