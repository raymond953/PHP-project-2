
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grades Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 900px;
            width: 100%;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        header {
            background: linear-gradient(120deg, #2c3e50 0%, #4a6491 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        
        .subtitle {
            font-size: 16px;
            opacity: 0.8;
        }
        
        .table-container {
            overflow-x: auto;
            padding: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 auto;
        }
        
        th {
            background-color: #f8f9fa;
            padding: 16px 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #e0e0e0;
        }
        
        td {
            padding: 14px 15px;
            border-bottom: 1px solid #eef0f3;
            color: #4a5568;
        }
        
        tr:hover {
            background-color: #f8fbff;
        }
        
        .grade-a {
            color: #27ae60;
            font-weight: bold;
        }
        
        .grade-b {
            color: #2e86de;
            font-weight: bold;
        }
        
        .grade-c {
            color: #f39c12;
            font-weight: bold;
        }
        
        .grade-d {
            color: #e67e22;
            font-weight: bold;
        }
        
        .grade-f {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .summary {
            padding: 20px;
            background-color: #f8f9fa;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            border-top: 1px solid #e0e0e0;
        }
        
        .summary-item {
            padding: 10px;
        }
        
        .summary-value {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        footer {
            text-align: center;
            padding: 20px;
            color: #7a879a;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            th, td {
                padding: 12px 10px;
            }
            
            .summary {
                flex-direction: column;
                text-align: center;
            }
            
            .summary-item {
                margin-bottom: 15px;
            }
        }
        
        @media (max-width: 480px) {
            header {
                padding: 20px 15px;
            }
            
            h1 {
                font-size: 22px;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Grades Report</h1>
            <p class="subtitle">Fall Semester 2023</p>
        </header>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Score</th>
                        <th>Grade</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>