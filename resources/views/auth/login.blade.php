
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Apex Furniture</title>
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
            width: 480px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px;
        }

        .form-container { width: 100%; max-width: 360px; }
        h2 { font-size: 27px; margin-bottom: 9px; }
        .subtitle { color: #78818a; margin-bottom: 30px; font-size: 14px; }

        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px; }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce0e4;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        input:focus { border-color: #b18a52; }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            color: #65707a;
            margin-bottom: 20px;
        }

        .remember input { width: auto; }

        button {
            width: 100%;
            padding: 14px;
            background: #b18a52;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background: #987343; }

        .footer { margin-top: 24px; text-align: center; font-size: 14px; color: #78818a; }
        a { color: #a47d46; text-decoration: none; font-weight: bold; }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-bottom: 16px;
        }

        @media (max-width: 800px) {
            .brand-panel { display: none; }
            .form-panel { width: 100%; min-height: 100vh; padding: 30px 22px; }
        }
    </style>
</head>
<body>

    <section class="brand-panel">
        <h1>APEX FURNITURE</h1>
        <p>
            A centralized platform for managing custom furniture
            orders, designs, materials and production.
        </p>
    </section>

    <section class="form-panel">
        <div class="form-container">
            <h2>Welcome back</h2>
            <p class="subtitle">Sign in to your Apex Furniture account.</p>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>

                <button type="submit">Sign In</button>
            </form>

            <div class="footer">
                Don't have an account?
                <a href="{{ route('register') }}">Create account</a>
            </div>
        </div>
    </section>

</body>
</html>
