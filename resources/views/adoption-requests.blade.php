<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Adoption Requests - PetFam</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            margin: 0;
            padding: 40px;
            color: #111;
        }

        .page {
            max-width: 1100px;
            margin: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 48px;
            margin: 0;
        }

        a {
            text-decoration: none;
            background: #111;
            color: #fff;
            padding: 12px 22px;
            border-radius: 30px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid #eee;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
        }

        th {
            background: #f7f7f7;
            text-align: left;
            padding: 16px;
        }

        td {
            padding: 16px;
            border-top: 1px solid #eee;
        }

        button {
            border: none;
            padding: 10px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 700;
        }

        .approve {
            background: #111;
            color: #fff;
        }

        .reject {
            background: #eee;
            color: #111;
        }

        form {
            display: inline;
        }
    </style>
</head>
<body>

    <div class="page">
        <div class="top">
            <h1>Adoption Requests</h1>
            <a href="/">Back</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Pet</th>
                    <th>User</th>
                    <th>Status</th>
                    <th>Message</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($requests as $request)
                    <tr>
                        <td>{{ $request->pet->name ?? 'N/A' }}</td>
                        <td>{{ $request->user->name ?? 'N/A' }}</td>
                        <td>{{ $request->status }}</td>
                        <td>{{ $request->message ?? 'N/A' }}</td>
                        <td>
                            @if($request->status === 'pending')
                                <form method="POST" action="{{ route('adoption.approve', $request->id) }}">
                                    @csrf
                                    <button type="submit" class="approve">Approve</button>
                                </form>

                                <form method="POST" action="{{ route('adoption.reject', $request->id) }}">
                                    @csrf
                                    <button type="submit" class="reject">Reject</button>
                                </form>
                            @else
                                Done
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No adoption requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>