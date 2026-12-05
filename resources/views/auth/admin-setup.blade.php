
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Setup | Apex Furniture</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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

        .brand-panel h1 {
            font-size: 38px;
            margin-bottom: 18px;
        }

        .brand-panel p {
            color: #c4ccd2;
            line-height: 1.8;
            max-width: 450px;
        }

        .form-panel {
            width: 500px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .form-container {
            width: 100%;
            max-width: 370px;
        }

        h2 {
            font-size: 26px;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #78818a;
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce0e4;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #b18a52;
        }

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

        button:hover {
            background: #987343;
        }

        .error {
            color: #b42318;
            font-size: 12px;
            margin-top: 6px;
        }

        .notice {
            background: #f8f3e9;
            color: #765b32;
            padding: 12px;
            border-radius: 6px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        @media (max-width: 800px) {
            .brand-panel {
                display: none;
            }

            .form-panel {
                width: 100%;
                min-height: 100vh;
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

    <section class="brand-panel">
        <h1>APEX FURNITURE</h1>

        <p>
            Establish your system administrator account
            to manage employees, clients, orders,
            inventory and production operations.
        </p>
    </section>

    <section class="form-panel">
        <div class="form-container">

            <h2>Administrator Setup</h2>

            <p class="subtitle">
                Create the first administrator account for
                Apex Custom Furniture & Commercial Interiors Ltd.
            </p>

            <div class="notice">
                This is a one-time setup page. Once the first
                administrator account is created, this page
                will no longer be accessible.
            </div>

            <form method="POST" action="{{ route('admin.setup') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Full name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                    >

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                    >

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm password</label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="setup_key">Private setup key</label>

                    <input
                        type="password"
                        id="setup_key"
                        name="setup_key"
                        required
                    >

                    @error('setup_key')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit">Create Administrator</button>

            </form>

        </div>
    </section>

</body>
</html>
