<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PetFam</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #000;
            min-height: 100vh;
        }

        .page {
            min-height: 100vh;
            padding: 32px 60px;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 70px;
        }

        .brand {
            font-size: 28px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .menu a {
            text-decoration: none;
            color: #000;
            font-size: 18px;
            padding: 14px 30px;
            border: 1px solid #333;
            border-radius: 40px;
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 470px;
            gap: 70px;
            align-items: center;
            max-width: 1200px;
            margin: auto;
        }

        .left h1 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 70px;
            line-height: 1.05;
            margin: 0 0 28px;
            max-width: 520px;
        }

        .left p {
            font-size: 19px;
            line-height: 1.7;
            max-width: 470px;
            margin: 0;
        }

        .register-card {
            background: #ffffff;
            border: 1px solid #eeeeee;
            border-radius: 35px;
            padding: 42px;
            box-shadow: 0 25px 65px rgba(0, 0, 0, 0.14);
        }

        .card-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .card-title h2 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 40px;
            margin: 0 0 10px;
        }

        .card-title p {
            margin: 0;
            color:40px;
            margin: 0 0 10px;
        }

        .card-title p {
            margin: 0;
            color: #666;
            font-size: 16px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 15px;
        }

        input,
        select {
            width: 100%;
            border: 1px solid #d8d8d8;
            border-radius: 16px;
            padding: 15px 16px;
            font-size: 15px;
            margin-bottom: 18px;
            outline: none;
            background: #fafafa;
        }

        input:focus,
        select:focus {
            border-color: #000;
            background: #fff;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 14px;
        }

        .register-btn {
            width: 100%;
            border: none;
            border-radius: 40px;
            background: #000;
            color: #fff;
            padding: 16px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 8px;
        }

        .register-btn:hover {
            background: #333;
        }

        .login-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #000;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 1000px) {
            .page {
                padding: 25px;
            }

            .navbar {
                flex-direction: column;
                gap: 25px;
            }

            .content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .left h1 {
                font-size: 48px;
            }

            .register-card {
                max-width: 500px;
                width: 100%;
                margin: auto;
            }
        }
    </style>
</head>
<body>

    <div class="page">
        <nav class="navbar">
            <div class="brand">
                <span>🐾</span>
                PetFam
            </div>

            <ul class="menu">
                <li><a href="{{ route('register') }}">Register</a></li>
            </ul>
        </nav>

        <main class="content">
            <section class="left">
                <h1>Join our pet loving family.</h1>

                <p>
                    Create your PetFam account and start helping pets find the care,
                    love, and safe homes they deserve.
                </p>
            </section>

            <section class="register-card">
                <div class="card-title">
                    <h2>Create account</h2>
                    <p>Register with your basic information</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <label for="name">Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                    >

                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <label for="role">Account Type</label>
                    <select id="role" name="role" required>
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="shelter" {{ old('role') === 'shelter' ? 'selected' : '' }}>Shelter</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>

                    @error('role')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <label for="shelter_name">Shelter Name</label>
                    <input
                        id="shelter_name"
                        type="text"
                        name="shelter_name"
                        value="{{ old('shelter_name') }}"
                        placeholder="Only for shelter account"
                    >

                    @error('shelter_name')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <label for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                    >

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <label for="password_confirmation">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                    >

                    @error('password_confirmation')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="register-btn">
                        Register
                    </button>

                    <a href="{{ route('login') }}" class="login-link">
                        Already registered? Login
                    </a>
                </form>
            </section>
        </main>
    </div>

</body>
</html>