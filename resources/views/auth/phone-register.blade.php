<!-- filepath: /Users/macbook/Documents/php-learn/project/mock/resources/views/auth/phone-register.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white p-8 rounded-lg shadow-md">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold">Sign up with Phone</h1>
                <p class="text-gray-600 mt-2">Enter your phone number to get started</p>
            </div>

            <!-- Step 1: Phone Number Input -->
            <div id="phone-step" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input type="tel" id="phone"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="+1 (555) 123-4567">
                    <div id="phone-error" class="text-red-500 text-sm mt-1 hidden"></div>
                </div>
                <button id="send-otp-btn"
                    class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    Send OTP
                </button>
            </div>

            <!-- Step 2: OTP Verification -->
            <div id="otp-step" class="space-y-4 hidden">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Enter OTP</label>
                    <input type="text" id="otp" maxlength="6"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-center text-2xl tracking-widest"
                        placeholder="000000">
                    <div id="otp-error" class="text-red-500 text-sm mt-1 hidden"></div>
                    <p class="text-sm text-gray-600 mt-2">OTP sent to <span id="phone-display"></span></p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">First Name</label>
                        <input type="text" id="first_name"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Last Name</label>
                        <input type="text" id="last_name"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <button id="verify-otp-btn"
                    class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Verify & Register
                </button>
                <button id="resend-otp-btn"
                    class="w-full bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    Resend OTP
                </button>
            </div>

            <!-- Back to login -->
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                    Back to Login
                </a>
            </div>
        </div>
    </div>

    <script>
        // Set up CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // DOM elements
        const phoneStep = document.getElementById('phone-step');
        const otpStep = document.getElementById('otp-step');
        const phoneInput = document.getElementById('phone');
        const otpInput = document.getElementById('otp');
        const firstNameInput = document.getElementById('first_name');
        const lastNameInput = document.getElementById('last_name');
        const phoneDisplay = document.getElementById('phone-display');
        const phoneError = document.getElementById('phone-error');
        const otpError = document.getElementById('otp-error');
        const sendOtpBtn = document.getElementById('send-otp-btn');
        const verifyOtpBtn = document.getElementById('verify-otp-btn');
        const resendOtpBtn = document.getElementById('resend-otp-btn');

        // Send OTP
        sendOtpBtn.addEventListener('click', async () => {
            const phone = phoneInput.value.trim();

            if (!phone) {
                showError('phone-error', 'Phone number is required');
                return;
            }

            setLoading(sendOtpBtn, true);
            hideError('phone-error');

            try {
                const response = await fetch('/auth/phone/send-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        phone: phone,
                        action: 'register'
                    })
                });

                const data = await response.json();

                if (data.success) {
                    phoneDisplay.textContent = data.phone;
                    phoneStep.classList.add('hidden');
                    otpStep.classList.remove('hidden');
                    otpInput.focus();

                    // Show OTP in development (remove in production)
                    if (data.otp) {
                        alert(`OTP: ${data.otp}`);
                    }
                } else {
                    showError('phone-error', data.message);
                }
            } catch (error) {
                showError('phone-error', 'Failed to send OTP. Please try again.');
            } finally {
                setLoading(sendOtpBtn, false);
            }
        });

        // Verify OTP
        verifyOtpBtn.addEventListener('click', async () => {
            const otp = otpInput.value.trim();
            const firstName = firstNameInput.value.trim();
            const lastName = lastNameInput.value.trim();

            if (!otp || otp.length !== 6) {
                showError('otp-error', 'Please enter a valid 6-digit OTP');
                return;
            }

            if (!firstName || !lastName) {
                showError('otp-error', 'First name and last name are required');
                return;
            }

            setLoading(verifyOtpBtn, true);
            hideError('otp-error');

            try {
                const response = await fetch('/auth/phone/verify-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        phone: phoneInput.value.trim(),
                        otp: otp,
                        action: 'register',
                        first_name: firstName,
                        last_name: lastName
                    })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = data.redirect_url;
                } else {
                    showError('otp-error', data.message);
                }
            } catch (error) {
                showError('otp-error', 'Verification failed. Please try again.');
            } finally {
                setLoading(verifyOtpBtn, false);
            }
        });

        // Resend OTP
        resendOtpBtn.addEventListener('click', () => {
            otpStep.classList.add('hidden');
            phoneStep.classList.remove('hidden');
            otpInput.value = '';
            firstNameInput.value = '';
            lastNameInput.value = '';
        });

        // Helper functions
        function showError(elementId, message) {
            const element = document.getElementById(elementId);
            element.textContent = message;
            element.classList.remove('hidden');
        }

        function hideError(elementId) {
            const element = document.getElementById(elementId);
            element.classList.add('hidden');
        }

        function setLoading(button, loading) {
            if (loading) {
                button.disabled = true;
                button.textContent = 'Loading...';
            } else {
                button.disabled = false;
                button.textContent = button.id === 'send-otp-btn' ? 'Send OTP' : 'Verify & Register';
            }
        }

        // Auto-submit when OTP is complete
        otpInput.addEventListener('input', (e) => {
            if (e.target.value.length === 6) {
                verifyOtpBtn.click();
            }
        });
    </script>
</body>

</html>