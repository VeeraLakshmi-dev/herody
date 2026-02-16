<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collect Data</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #333;
        }

        .container {
            background: white;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            border: 1px solid #e9ecef;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #212529;
            font-size: 24px;
            font-weight: 500;
        }

        .success-message {
            background-color: #f8f9fa;
            color: #333;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #dee2e6;
        }

        .error-list {
            background-color: #f8f9fa;
            color: #333;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            list-style: none;
            border: 1px solid #dee2e6;
        }

        .error-list li {
            margin-bottom: 5px;
        }

        .error-list li:before {
            content: "• ";
            margin-right: 5px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #495057;
            font-weight: 500;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 16px;
            font-family: inherit;
            background-color: white;
            transition: border-color 0.2s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: #6c757d;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-btn {
            width: 100%;
            background-color: #212529;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .submit-btn:hover {
            background-color: #495057;
        }

        .submit-btn:active {
            background-color: #343a40;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px;
                margin: 10px;
            }
            
            h2 {
                font-size: 20px;
            }
        }

        /* Clean focus states */
        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            box-shadow: 0 0 0 2px rgba(108, 117, 125, 0.2);
        }

        /* Simple required field indicator */
        .required:after {
            content: " *";
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Collect Data</h2>
        
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif
        
        @if($errors->any())
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        
        <form action="{{ url('employer/collect-data/store') }}" method="POST">
            {{ csrf_field() }}
            
            <div class="form-group">
                <label for="name" class="required">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}">
            </div>
            
            <div class="form-group">
                <label for="email" class="required">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}">
            </div>
            
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}">
            </div>
            
            <div class="form-group">
                <label for="details">Details</label>
                <textarea name="details" id="details">{{ old('details') }}</textarea>
            </div>
            
            <button type="submit" class="submit-btn">Save</button>
        </form>
    </div>
</body>
</html>