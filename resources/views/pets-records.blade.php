<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pets Records - PetFam</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #000;
        }

        .page {
            min-height: 100vh;
            padding: 32px 60px;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 55px;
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
            display: flex;
            gap: 25px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

        .menu a,
        .logout-btn {
            text-decoration: none;
            color: #000;
            background: #fff;
            border: 1px solid transparent;
            padding: 13px 26px;
            border-radius: 40px;
            font-size: 16px;
            cursor: pointer;
        }

        .menu a:hover,
        .menu a.active,
        .logout-btn:hover {
            border-color: #333;
        }

        .logout-form {
            margin: 0;
        }

        .header {
            max-width: 1100px;
            margin: 0 auto 30px;
        }

        .header h1 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 58px;
            line-height: 1.1;
            margin: 0 0 15px;
        }

        .header p {
            font-size: 18px;
            color: #555;
            line-height: 1.7;
            max-width: 650px;
            margin: 0;
        }

        .search-card {
            max-width: 1100px;
            margin: 0 auto 25px;
            background: #fff;
            border: 1px solid #eeeeee;
            border-radius: 28px;
            padding: 25px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
        }

        .search-form {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-form input {
            flex: 1;
            padding: 15px 18px;
            border: 1px solid #d8d8d8;
            border-radius: 18px;
            font-size: 15px;
            outline: none;
            background: #fafafa;
        }

        .search-form input:focus {
            border-color: #000;
            background: #fff;
        }

        .search-form button,
        .clear-btn {
            border: none;
            background: #000;
            color: #fff;
            padding: 15px 28px;
            border-radius: 35px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
        }

        .clear-btn {
            background: #f1f1f1;
            color: #000;
        }

        .records-card {
            max-width: 1100px;
            margin: auto;
            background: #fff;
            border: 1px solid #eeeeee;
            border-radius: 30px;
            box-shadow: 0 22px 55px rgba(0, 0, 0, 0.10);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f7f7f7;
            text-align: left;
            padding: 18px;
            font-size: 15px;
        }

        td {
            padding: 18px;
            border-top: 1px solid #eeeeee;
            color: #444;
            font-size: 15px;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 30px;
            background: #f1f1f1;
            color: #000;
            font-weight: 800;
            font-size: 13px;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #666;
            font-size: 17px;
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
                flex-wrap: wrap;
                justify-content: center;
            }

            .header h1 {
                font-size: 42px;
            }

            .search-form {
                flex-direction: column;
                align-items: stretch;
            }

            .records-card {
                overflow-x: auto;
            }

            table {
                min-width: 850px;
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
                <li><a href="/">Home</a></li>
                <li><a class="active" href="/pets-records">Pets Records</a></li>
                <li><a href="/pets/create">Sponsor a pet</a></li>

                @auth
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-btn">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </nav>

        <section class="header">
            <h1>Pets records.</h1>
            <p>
                View all pets registered in PetFam. This screen is only for viewing records
                and searching pets by their status.
            </p>
        </section>

        <section class="search-card">
            <form method="GET" action="/pets-records" class="search-form">
                <input
                    type="text"
                    name="status"
                    value="{{ $status ?? '' }}"
                    placeholder="Search by pet status, example: available, adopted, pending"
                >

                <button type="submit">Search</button>

                @if(!empty($status))
                    <a href="/pets-records" class="clear-btn">Clear</a>
                @endif
            </form>
        </section>

        <section class="records-card">
            <table>
                <thead>
                    <tr>
                        <th>Pet Name</th>
                        <th>Species</th>
                        <!-- <th>Breed</th> -->
                        <th>Age</th>
                        <!-- <th>Gender</th> -->
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pets ?? [] as $pet)
                        <tr>
                            <td>{{ $pet->name ?? 'N/A' }}</td>
                            <td>{{ $pet->species ?? $pet->type ?? 'N/A' }}</td>
                            <!-- <td>{{ $pet->breed ?? 'N/A' }}</td> -->
                            <td>{{ $pet->age ?? 'N/A' }}</td>
                            <!-- <td>{{ $pet->gender ?? 'N/A' }}</td> -->
                            <td>
                                <span class="status">
                                    {{ $pet->status ?? 'N/A' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                No pets records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

</body>
</html>