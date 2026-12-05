<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Apex Furniture</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f4f5f7;
            color: #20252b;
        }

        .brand-panel {
            flex: 1;
            background: #202c35;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 70px;
        }

        .brand-panel h1 { font-size: 38px; margin-bottom: 18px; }
        .brand-panel p { color: #c4ccd2; line-height: 1.8; max-width: 450px; }

        .form-panel {
            width: 540px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 35px;
        }

        .form-container { width: 100%; max-width: 390px; }
        h2 { font-size: 27px; margin-bottom: 9px; }
        .subtitle { color: #78818a; margin-bottom: 25px; font-size: 14px; }

        .form-group { margin-bottom: 16px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce0e4;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus { border-color: #b18a52; }

        button {
            width: 100%;
            padding: 14px;
            background: #b18a52;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        button:hover { background: #987343; }

        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 14px;
            color: #78818a;
        }

        a { color: #a47d46; text-decoration: none; font-weight: bold; }

        .error {
            color: #b42318;
            font-size: 12px;
            margin-top: 6px;
        }

        .section-heading {
            font-size: 15px;
            margin: 22px 0 15px;
            padding-bottom: 9px;
            border-bottom: 1px solid #edf0f2;
        }

        .hint {
            font-size: 11px;
            color: #78818a;
            margin-top: 5px;
        }

        @media (max-width: 800px) {
            .brand-panel { display: none; }
            .form-panel {
                width: 100%;
                min-height: 100vh;
                padding: 35px 22px;
            }
        }
    </style>
</head>

<body>

    <section class="brand-panel">
        <h1>APEX FURNITURE</h1>
        <p>
            Custom furniture and commercial interiors,
            managed with precision from design to delivery.
        </p>
    </section>

    <section class="form-panel">
        <div class="form-container">

            <h2>Create your account</h2>
            <p class="subtitle">Register to access your client portal.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <h3 class="section-heading">Account Information</h3>

                <div class="form-group">
                    <label for="name">Full name *</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email address *</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}" required>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone number *</label>
                    <input type="tel" id="phone" name="phone"
                           value="{{ old('phone') }}" required>
                    @error('phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <h3 class="section-heading">Client Information</h3>

                <div class="form-group">
                    <label for="client_type">Client type *</label>
                    <select id="client_type" name="client_type" required>
                        <option value="">Select client type</option>
                        <option value="individual" @selected(old('client_type') === 'individual')>
                            Individual
                        </option>
                        <option value="corporate" @selected(old('client_type') === 'corporate')>
                            Corporate
                        </option>
                    </select>
                    @error('client_type')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="company_name">Company name</label>
                    <input type="text" id="company_name" name="company_name"
                           value="{{ old('company_name') }}">
                    <p class="hint">Required for corporate clients.</p>
                    @error('company_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address">Physical address *</label>
                    <input type="text" id="address" name="address"
                           value="{{ old('address') }}" required>
                    @error('address')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="city">City *</label>
                    <input type="text" id="city" name="city"
                           value="{{ old('city') }}" required>
                    @error('city')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <h3 class="section-heading">Security</h3>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password"
                           required minlength="8">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm password *</label>
                    <input type="password" id="password_confirmation"
                           name="password_confirmation" required minlength="8">
                </div>

                <button type="submit">Create Client Account</button>
            </form>

            <div class="footer">
                Already have an account?
                <a href="{{ route('login') }}">Sign in</a>
            </div>

        </div>
    </section>

</body>
</html>