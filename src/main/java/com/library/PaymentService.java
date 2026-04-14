package com.library;

import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class PaymentService {

    public static class PaymentResult {
        private boolean success;
        private String transactionId;
        private String message;

        public PaymentResult(boolean success, String transactionId, String message) {
            this.success = success;
            this.transactionId = transactionId;
            this.message = message;
        }

        // Getters
        public boolean isSuccess() { return success; }
        public String getTransactionId() { return transactionId; }
        public String getMessage() { return message; }
    }

    public static class FineData {
        private List<FineItem> fines;
        private double totalFine;

        public FineData(List<FineItem> fines, double totalFine) {
            this.fines = fines;
            this.totalFine = totalFine;
        }

        // Getters
        public List<FineItem> getFines() { return fines; }
        public double getTotalFine() { return totalFine; }
    }

    public static class FineItem {
        private String bookTitle;
        private int daysOverdue;
        private double fineAmount;

        public FineItem(String bookTitle, int daysOverdue, double fineAmount) {
            this.bookTitle = bookTitle;
            this.daysOverdue = daysOverdue;
            this.fineAmount = fineAmount;
        }

        // Getters
        public String getBookTitle() { return bookTitle; }
        public int getDaysOverdue() { return daysOverdue; }
        public double getFineAmount() { return fineAmount; }
    }

    public PaymentResult processPayment(double amount, String paymentMethod, int userId, String description, Connection conn) {
        if (amount <= 0) {
            return new PaymentResult(false, null, "Invalid payment amount");
        }

        // Generate transaction ID
        String transactionId = "TXN_" + System.currentTimeMillis() + "_" + (int)(Math.random() * 10000);

        // In a real implementation, integrate with payment gateway here
        // For demo purposes, we'll simulate payment processing
        String status = "completed";

        // Record payment in database
        String sql = "INSERT INTO payments (transaction_id, user_id, amount, payment_method, description, status, created_at) " +
                    "VALUES (?, ?, ?, ?, ?, ?, NOW())";

        try (PreparedStatement stmt = conn.prepareStatement(sql)) {
            stmt.setString(1, transactionId);
            stmt.setInt(2, userId);
            stmt.setDouble(3, amount);
            stmt.setString(4, paymentMethod);
            stmt.setString(5, description);
            stmt.setString(6, status);

            if (stmt.executeUpdate() > 0) {
                return new PaymentResult(true, transactionId, "Payment processed successfully");
            } else {
                return new PaymentResult(false, null, "Payment processing failed");
            }
        } catch (SQLException e) {
            e.printStackTrace();
            return new PaymentResult(false, null, "Database error: " + e.getMessage());
        }
    }

    public List<Payment> getPaymentHistory(int userId, Connection conn) {
        List<Payment> payments = new ArrayList<>();
        String sql = "SELECT * FROM payments WHERE user_id = ? ORDER BY created_at DESC";

        try (PreparedStatement stmt = conn.prepareStatement(sql)) {
            stmt.setInt(1, userId);
            try (ResultSet rs = stmt.executeQuery()) {
                while (rs.next()) {
                    payments.add(new Payment(
                        rs.getInt("id"),
                        rs.getString("transaction_id"),
                        rs.getInt("user_id"),
                        rs.getDouble("amount"),
                        rs.getString("payment_method"),
                        rs.getString("description"),
                        rs.getString("status"),
                        rs.getTimestamp("created_at")
                    ));
                }
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }

        return payments;
    }

    public FineData calculateOverdueFines(int memberId, Connection conn) {
        List<FineItem> fines = new ArrayList<>();
        double totalFine = 0;
        double finePerDay = 0.50; // $0.50 per day overdue

        String sql = "SELECT b.title, DATEDIFF(CURDATE(), ib.due_date) as days_overdue " +
                    "FROM issued_books ib JOIN books b ON ib.book_id = b.id " +
                    "WHERE ib.member_id = ? AND ib.status = 'overdue'";

        try (PreparedStatement stmt = conn.prepareStatement(sql)) {
            stmt.setInt(1, memberId);
            try (ResultSet rs = stmt.executeQuery()) {
                while (rs.next()) {
                    int days = Math.max(0, rs.getInt("days_overdue"));
                    double fine = days * finePerDay;
                    totalFine += fine;

                    fines.add(new FineItem(rs.getString("title"), days, fine));
                }
            }
        } catch (SQLException e) {
            e.printStackTrace();
        }

        return new FineData(fines, totalFine);
    }

    public PaymentResult payFine(int memberId, double amount, String paymentMethod, Connection conn) {
        FineData fineData = calculateOverdueFines(memberId, conn);

        if (fineData.getTotalFine() == 0) {
            return new PaymentResult(false, null, "No outstanding fines");
        }

        if (amount < fineData.getTotalFine()) {
            return new PaymentResult(false, null, "Payment amount insufficient");
        }

        // Process payment
        PaymentResult result = processPayment(amount, paymentMethod, memberId, "Library fine payment", conn);

        if (result.isSuccess()) {
            // Mark overdue books as returned
            String sql = "UPDATE issued_books SET status = 'returned' WHERE member_id = ? AND status = 'overdue'";
            try (PreparedStatement stmt = conn.prepareStatement(sql)) {
                stmt.setInt(1, memberId);
                stmt.executeUpdate();
            } catch (SQLException e) {
                e.printStackTrace();
            }
        }

        return result;
    }
}