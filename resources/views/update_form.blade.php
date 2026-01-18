<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Management</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f8;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 15px;
            color: #333;
        }

        .employee-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .employee-form input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .employee-form button {
            grid-column: span 2;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        .employee-form button:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #007bff;
            color: #fff;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

    </style>
</head>
<body>
    <div>
        @if(session('success')){
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    {{ session('success') }}
            </div>
         }

        @endif

    <h2>Update Employee</h2>

    <form class="employee-form" action="" method="POST">
        @csrf
        <input type="text" placeholder="Full Name" name="name" value="{{$emp->name}}" required>

        <!-- if (error('title')){$message} -->
        <input type="email" placeholder="Email" name="email" value="{{$emp->email}}" required>
        <input type="text" placeholder="Phone" value="{{$emp->phone}}" name="phone" >
        <input type="text" placeholder="Position" name="position" value="{{$emp->position}}" required>
        <input type="number" placeholder="Salary" name="salary" step="0.01" value="{{$emp->salary}}" required>
        <input type="date" name="hired_date" value="{{$emp->hired_date}}" required>

        <button type="submit">Update Employee</button>
    </form>

    </div>
</body>
</html>