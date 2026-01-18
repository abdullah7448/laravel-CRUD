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

<div class="container">

    @if (session('success'))
        <div>
           <h2 style="color:green"> {{ session('success') }}</h2>
        </div>
    @endif

    <h2>Add Employee</h2>

    <form class="employee-form" action="{{route('store')}}" method="POST">
        @csrf
        <input type="text" placeholder="Full Name" name="name" value="{{old('name')}}" required>

        <!-- if (error('title')){$message} -->
        <input type="email" placeholder="Email" name="email" value="{{old('email')}}" required>
        <input type="text" placeholder="Phone" value="{{old('phone')}}" name="phone" >
        <input type="text" placeholder="Position" name="position" value="{{old('position')}}" required>
        <input type="number" placeholder="Salary" name="salary" step="0.01" value="{{old('salary')}}" required>
        <input type="date" name="hired_date" value="{{old('hired_date')}}" required>

        <button type="submit">Add Employee</button>
    </form>

    <h2>Employee List</h2>
    <table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Position</th>
            <th>Salary</th>
            <th>Hired Date</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($employe as $employe)
        <tr>
            <td>{{$employe->name}}</td>
            <td>{{$employe->email}}</td>
            <td>{{$employe->phone}}</td>
            <td>{{$employe->position}}</td>
            <td>{{$employe->salary}}</td>
            <td>{{$employe->hired_date}}</td>
            <td>
                <a  href="/update/{{$employe->id}}" class="btn edit-btn" style="margin-bottom: 4px; display:inline-block; padding:4px; border-radius:3px; border:1px solid black ">Update</a>
                <a href="/delete/{{$employe->id}}" class="btn delete-btn" style=" padding:4px; border-radius:3px; border:1px solid black ">Delete</a>
            </td>
        </tr>
        @endforeach
        
    </tbody>
</table>
</div>

</body>
</html>
