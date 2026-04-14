<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%@ taglib prefix="c" uri="http://java.sun.com/jsp/jstl/core" %>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XML Data Management - Library Management System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .xml-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        .xml-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .xml-section h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        .export-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input[type="file"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .receipt-form {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="xml-container">
        <h1><i class="fas fa-file-code"></i> XML Data Management</h1>

        <!-- Export Section -->
        <div class="xml-section">
            <h2><i class="fas fa-download"></i> Export Data to XML</h2>
            <p>Export library data in XML format for backup, migration, or external processing.</p>

            <div class="export-buttons">
                <a href="xml?action=export_books" class="btn btn-primary">
                    <i class="fas fa-book"></i> Export Books
                </a>

                <a href="xml?action=export_members" class="btn btn-secondary">
                    <i class="fas fa-users"></i> Export Members
                </a>

                <a href="xml?action=export_payments" class="btn btn-success">
                    <i class="fas fa-credit-card"></i> Export Payments
                </a>
            </div>
        </div>

        <!-- Import Section -->
        <div class="xml-section">
            <h2><i class="fas fa-upload"></i> Import Data from XML</h2>
            <p>Import books data from XML file. Existing books with same ISBN will be updated.</p>

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="import_books">

                <div class="form-group">
                    <label for="xml_file">Select XML File:</label>
                    <input type="file" id="xml_file" name="xml_file" accept=".xml" required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-upload"></i> Import Books
                </button>
            </form>
        </div>

        <!-- Payment Receipts Section -->
        <div class="xml-section">
            <h2><i class="fas fa-receipt"></i> Generate Payment Receipts</h2>
            <p>Generate XML receipts for payment transactions.</p>

            <form method="get" action="xml" class="receipt-form">
                <input type="hidden" name="action" value="receipt">

                <div class="form-group">
                    <label for="transaction_id">Transaction ID:</label>
                    <input type="text" id="transaction_id" name="transaction_id"
                           placeholder="Enter transaction ID" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-file-invoice"></i> Generate XML Receipt
                </button>
            </form>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <a href="index.jsp" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Library
            </a>
        </div>
    </div>
</body>
</html>