<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collected Data</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #e9ecef;
            text-align: center;
        }

        .header h1 {
            color: #212529;
            font-size: 28px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .header p {
            color: #6c757d;
            font-size: 16px;
        }

        .actions {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            text-decoration: none;
            color: #495057;
            background-color: white;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-block;
        }

        .btn:hover {
            background-color: #f8f9fa;
            border-color: #6c757d;
            color: #495057;
        }

        .btn-primary {
            background-color: #212529;
            color: white;
            border-color: #212529;
        }

        .btn-primary:hover {
            background-color: #495057;
            border-color: #495057;
            color: white;
        }

        .data-count {
            color: #6c757d;
            font-size: 14px;
        }

        .table-wrapper {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #e9ecef;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table th {
            background-color: #f8f9fa;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e9ecef;
        }

        .table td {
            padding: 16px 20px;
            color: #495057;
            vertical-align: top;
            border-bottom: 1px solid #f1f3f4;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .name-cell {
            font-weight: 600;
            color: #212529;
        }

        .email-cell {
            color: #6c757d;
            font-family: monospace;
        }

        .details-cell {
            max-width: 300px;
            line-height: 1.4;
        }

        .date-cell {
            white-space: nowrap;
            font-size: 13px;
            color: #6c757d;
        }

        .empty-state {
            background: white;
            border-radius: 8px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #e9ecef;
        }

        .empty-state h3 {
            color: #6c757d;
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #6c757d;
            margin-bottom: 25px;
        }

        .search-box {
            margin-bottom: 20px;
        }

        .search-input {
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
            width: 100%;
            max-width: 300px;
            background: white;
        }

        .search-input:focus {
            outline: none;
            border-color: #6c757d;
            box-shadow: 0 0 0 2px rgba(108, 117, 125, 0.2);
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 3px;
        }

        .btn-edit {
            background-color: #6c757d;
            color: white;
            border-color: #6c757d;
        }

        .btn-edit:hover {
            background-color: #495057;
            border-color: #495057;
            color: white;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            border-color: #dc3545;
        }

        .btn-delete:hover {
            background-color: #c82333;
            border-color: #c82333;
            color: white;
        }

        .serial-number {
            color: #6c757d;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 0 10px;
            }
            
            .header {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .table-wrapper {
                overflow-x: auto;
            }
            
            .table {
                min-width: 700px;
            }
            
            .table th,
            .table td {
                padding: 12px 15px;
            }
            
            .details-cell {
                max-width: 200px;
            }
        }

        @media (max-width: 480px) {
            .table {
                min-width: 600px;
            }
            
            .details-cell {
                max-width: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Collected Data</h1>
        </div>

        <div class="actions">
            <div class="data-count">
                <strong>{{ $data->count() }}</strong> total entries
            </div>
        </div>

        @if($data->count() > 0)
            <div class="table-wrapper">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Title</th>
                            <th>Details</th>
                            <th>Date</th>
                            <!--<th>Actions</th>-->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                        <tr>
                            <td class="serial-number">{{ $loop->iteration }}</td>
                            <td class="name-cell">{{ $item->name }}</td>
                            <td class="email-cell">{{ $item->email }}</td>
                            <td>{{ $item->title }}</td>
                            <td class="details-cell">{{ Str::limit($item->details, 100) }}</td>
                            <td class="date-cell">
                                {{ $item->created_at->format('M j, Y') }}<br>
                            </td>
                            <!--<td>-->
                            <!--    <div class="action-buttons">-->
                            <!--        <a href="" class="btn btn-edit btn-small">Edit</a>-->
                            <!--        <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this entry?')">-->
                            <!--            {{ csrf_field() }}-->
                            <!--            {{ method_field('DELETE') }}-->
                            <!--            <button type="submit" class="btn btn-delete btn-small">Delete</button>-->
                            <!--        </form>-->
                            <!--    </div>-->
                            <!--</td>-->
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <h3>No data collected yet</h3>
                <p>Start collecting data by creating your first entry.</p>
                <a href="{{ url('collect-data') }}" class="btn btn-primary">Create First Entry</a>
            </div>
        @endif
    </div>

    <script>
       

    </script>
</body>
</html>