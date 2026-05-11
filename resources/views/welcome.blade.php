<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetFam</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #111;
        }

        .page {
            min-height: 100vh;
            padding: 35px 60px;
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
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .menu a,
        .logout-btn {
            text-decoration: none;
            color: #111;
            background: #fff;
            border: 1px solid transparent;
            padding: 13px 26px;
            border-radius: 40px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s;
        }

        .menu a:hover,
        .logout-btn:hover {
            border-color: #333;
        }

        .logout-form {
            margin: 0;
        }

        .hero {
            max-width: 1000px;
            margin: auto;
        }

        .welcome-card {
            background: #ffffff;
            border: 1px solid #eeeeee;
            border-radius: 38px;
            padding: 55px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.10);
            margin-bottom: 35px;
        }

        .welcome-card h1 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 58px;
            line-height: 1.1;
            margin: 0 0 18px;
        }

        .welcome-card p {
            font-size: 18px;
            color: #555;
            line-height: 1.7;
            max-width: 650px;
            margin: 0;
        }

        .user-info {
            margin-top: 28px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .badge {
            background: #f4f4f4;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 700;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .card {
            background: #fff;
            border: 1px solid #eeeeee;
            border-radius: 28px;
            padding: 30px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
        }

        .card h3 {
            margin: 0 0 12px;
            font-size: 22px;
        }

        .card p {
            margin: 0 0 25px;
            color: #666;
            line-height: 1.6;
        }

        .card a {
            display: inline-block;
            background: #111;
            color: #fff;
            text-decoration: none;
            padding: 13px 24px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 14px;
        }

        .card a:hover {
            background: #333;
        }

        @media (max-width: 900px) {
            .page {
                padding: 25px;
            }

            .navbar {
                flex-direction: column;
                gap: 22px;
            }

            .menu {
                justify-content: center;
            }

            .welcome-card {
                padding: 35px;
            }

            .welcome-card h1 {
                font-size: 42px;
            }
        }
    </style>
</head>
<body>

    <div class="page">
        <nav class="navbar">
            <div class="brand">
                🐾 PetFam
            </div>

            <div class="menu">
                @auth
                    <a href="{{ route('pets.index') }}">Pets</a>

                    @if(in_array(auth()->user()->role, ['user', 'admin']))
                        <a href="{{ route('favorites.index') }}">Favorites</a>
                    @endif

                    @if(in_array(auth()->user()->role, ['shelter', 'admin']))
                        <a href="{{ route('pets.create') }}">Sponsor a pet</a>
                        <a href="{{ route('pets-records') }}">Pets Records</a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('adoption.index') }}">Adoption Requests</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                @else
                    <a href="{{ route('register') }}">Register</a>
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </nav>

        <main class="hero">
            <section class="welcome-card">
                @auth
                    <h1>Hello, {{ auth()->user()->name }}.</h1>

                    @if(auth()->user()->role === 'user')
                        <p>
                            Welcome back to PetFam. You can browse pets, view pet details,
                            save pets to favorites, and send adoption requests.
                        </p>
                    @elseif(auth()->user()->role === 'shelter')
                        <p>
                            Welcome back to PetFam. You can browse pets, add pets,
                            manage pet records, and update medical records.
                        </p>
                    @elseif(auth()->user()->role === 'admin')
                        <p>
                            Welcome back to PetFam. You have full platform access.
                            You can browse pets as a user, save favorites, manage pets,
                            manage records, and review adoption requests.
                        </p>
                    @endif

                    <div class="user-info">
                        <div class="badge">
                            Email: {{ auth()->user()->email }}
                        </div>

                        <div class="badge">
                            Role: {{ auth()->user()->role ?? 'user' }}
                        </div>

                        @if(auth()->user()->role === 'shelter' && auth()->user()->shelter_name)
                            <div class="badge">
                                Shelter: {{ auth()->user()->shelter_name }}
                            </div>
                        @endif
                    </div>
                @else
                    <h1>Get your family a new member.</h1>
                    <p>
                        Open your doors and hearts to pets in need of a home.
                        Join PetFam and help animals find safe homes.
                    </p>
                @endauth
            </section>

            <section class="cards">
                @auth
                    <div class="card">
                        <h3>Browse Pets</h3>
                        <p>View available pets and open each pet details page.</p>
                        <a href="{{ route('pets.index') }}">View Pets</a>
                    </div>

                    @if(in_array(auth()->user()->role, ['user', 'admin']))
                        <div class="card">
                            <h3>My Favorites</h3>
                            <p>Save pets you like and return to them later from your favorites page.</p>
                            <a href="{{ route('favorites.index') }}">View Favorites</a>
                        </div>
                    @endif

                    @if(in_array(auth()->user()->role, ['shelter', 'admin']))
                        <div class="card">
                            <h3>Sponsor a Pet</h3>
                            <p>Add a pet to the platform and help it find a caring family.</p>
                            <a href="{{ route('pets.create') }}">Add Pet</a>
                        </div>

                        <div class="card">
                            <h3>Pets Records</h3>
                            <p>View the list of pets and search records by pet status.</p>
                            <a href="{{ route('pets-records') }}">View Records</a>
                        </div>

                        <div class="card">
                            <h3>Medical Records</h3>
                            <p>Open pet details to add and view medical records for each pet.</p>
                            <a href="{{ route('pets.index') }}">View Medical Records</a>
                        </div>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <div class="card">
                            <h3>Adoption Requests</h3>
                            <p>Review adoption requests and approve or reject them.</p>
                            <a href="{{ route('adoption.index') }}">View Requests</a>
                        </div>
                    @endif
                @else
                    <div class="card">
                        <h3>Create Account</h3>
                        <p>Register to start using PetFam.</p>
                        <a href="{{ route('register') }}">Register</a>
                    </div>

                    <div class="card">
                        <h3>Already Registered?</h3>
                        <p>Login to continue using your PetFam account.</p>
                        <a href="{{ route('login') }}">Login</a>
                    </div>
                @endauth
            </section>
        </main>
    </div>

</body>
</html>