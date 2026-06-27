<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Caregories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body>
    <div class="container">
        <h1>All Categories</h1>
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $cateory)
                    <tr>
                        <td>{{ $cateory['id'] }}</td>
                        <td>{{ $cateory['name'] }}</td>
                        <td>
                            <a href="" class="btn btn-sm btn-info"><i class="fa fa-eye"></i></a>
                            <a href="" class="btn btn-sm btn-primary"> <i class="fas fa-edit"></i></a>
                            <a href="" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
    <p>All Copyright reserved to <a href="">{{ $dev_name }}</a>{{ date('Y') }}</p>
</body>

</html>
