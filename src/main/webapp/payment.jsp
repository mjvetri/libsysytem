<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%@ taglib prefix="c" uri="http://java.sun.com/jsp/jstl/core" %>
<%@ taglib prefix="fmt" uri="http://java.sun.com/jsp/jstl/fmt" %>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Center - Library Management System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .payment-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .fine-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .fine-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .total-fine {
            font-size: 1.2em;
            font-weight: bold;
            color: #dc3545;
        }
        .payment-form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .payment-history {
            margin-top: 30px;
        }
        .payment-history table {
            width: 100%;
            border-collapse: collapse;
        }
        .payment-history th, .payment-history td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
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
    </style>
</head>
<body>
    <div class="payment-container">
        <h1><i class="fas fa-credit-card"></i> Payment Center</h1>

        <c:if test="${not empty sessionScope.successMessage}">
            <div class="success-message">${sessionScope.successMessage}</div>
            <c:remove var="successMessage" scope="session"/>
        </c:if>

        <c:if test="${not empty sessionScope.errorMessage}">
            <div class="error-message">${sessionScope.errorMessage}</div>
            <c:remove var="errorMessage" scope="session"/>
        </c:if>

        <!-- Fine Summary -->
        <div class="fine-summary">
            <h2>Outstanding Fines</h2>
            <c:choose>
                <c:when test="${empty fineData.fines}">
                    <p>No outstanding fines. Great job!</p>
                </c:when>
                <c:otherwise>
                    <c:forEach var="fine" items="${fineData.fines}">
                    <div class="fine-item">
                        <span>${fine.bookTitle} (${fine.daysOverdue} days overdue)</span>
                        <span>$<fmt:formatNumber value="${fine.fineAmount}" pattern="0.00"/></span>
                    </div>
                    </c:forEach>
                    <div class="fine-item total-fine">
                        <span>Total Amount Due:</span>
                        <span>$<fmt:formatNumber value="${fineData.totalFine}" pattern="0.00"/></span>
                    </div>
                </c:otherwise>
            </c:choose>
        </div>

        <!-- Payment Form -->
        <c:if test="${fineData.totalFine > 0}">
        <div class="payment-form">
            <h2>Make Payment</h2>
            <form method="post">
                <input type="hidden" name="action" value="pay_fine">

                <div class="form-group">
                    <label for="amount">Payment Amount ($)</label>
                    <input type="number" id="amount" name="amount" step="0.01"
                           min="${fineData.totalFine}"
                           value="<fmt:formatNumber value='${fineData.totalFine}' pattern='0.00' />" required>
                </div>

                <div class="form-group">
                    <label for="payment_method">Payment Method</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="debit_card">Debit Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                    <i class="fas fa-credit-card"></i> Pay Now
                </button>
            </form>
        </div>
        </c:if>

        <!-- Payment History -->
        <div class="payment-history">
            <h2>Payment History</h2>
            <c:choose>
                <c:when test="${empty paymentHistory}">
                    <p>No payment history found.</p>
                </c:when>
                <c:otherwise>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Transaction ID</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <c:forEach var="payment" items="${paymentHistory}">
                        <tr>
                            <td><fmt:formatDate value="${payment.createdAt}" pattern="MMM dd, yyyy"/></td>
                            <td>${payment.transactionId}</td>
                            <td>$<fmt:formatNumber value="${payment.amount}" pattern="0.00"/></td>
                            <td>${payment.paymentMethod}</td>
                            <td>${payment.description}</td>
                            <td><span class="status-${payment.status}">${payment.status}</span></td>
                        </tr>
                        </c:forEach>
                    </tbody>
                </table>
                </c:otherwise>
            </c:choose>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <a href="index.jsp" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Library
            </a>
        </div>
    </div>
</body>
</html>