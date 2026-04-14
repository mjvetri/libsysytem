package com.library;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.SQLException;
import java.util.List;

/**
 * Test class for Library Management System
 * Tests database connection, payment functions, and XML functionality
 */
public class LibraryTest {

    // Database configuration - update these to match your setup
    private static final String DB_URL = "jdbc:mysql://localhost:3306/library_db";
    private static final String DB_USER = "root";
    private static final String DB_PASS = "";

    public static void main(String[] args) {
        System.out.println("=== Library Management System Test ===\n");

        // Test database connection
        testDatabaseConnection();

        // Test payment service
        testPaymentService();

        // Test XML service
        testXMLService();

        System.out.println("\n=== Test Complete ===");
    }

    private static void testDatabaseConnection() {
        System.out.println("Testing Database Connection...");
        try {
            Connection conn = DriverManager.getConnection(DB_URL, DB_USER, DB_PASS);
            System.out.println("✓ Database connection successful");
            conn.close();
        } catch (SQLException e) {
            System.out.println("✗ Database connection failed: " + e.getMessage());
        }
    }

    private static void testPaymentService() {
        System.out.println("\nTesting Payment Service...");

        PaymentService paymentService = new PaymentService();

        try {
            // Test fine calculation
            double fine = paymentService.calculateFine("2024-01-01", "2024-01-11"); // 10 days
            System.out.println("✓ Fine calculation (10 days): $" + String.format("%.2f", fine));

            // Test payment processing
            Payment payment = new Payment();
            payment.setMemberId(1);
            payment.setAmount(5.00);
            payment.setPaymentMethod("Credit Card");
            payment.setDescription("Test payment");

            int paymentId = paymentService.processPayment(payment);
            System.out.println("✓ Payment processing successful (ID: " + paymentId + ")");

        } catch (Exception e) {
            System.out.println("✗ Payment service test failed: " + e.getMessage());
        }
    }

    private static void testXMLService() {
        System.out.println("\nTesting XML Service...");

        XMLService xmlService = new XMLService();

        try {
            // Test XML export
            String booksXML = xmlService.exportBooksToXML();
            System.out.println("✓ Books XML export successful (" + booksXML.length() + " characters)");

            // Test payment receipt XML
            String receiptXML = xmlService.generatePaymentReceiptXML(1);
            System.out.println("✓ Payment receipt XML generation successful");

            // Test XML import
            String importResult = xmlService.importBooksFromXML(booksXML);
            System.out.println("✓ Books XML import successful: " + importResult);

        } catch (Exception e) {
            System.out.println("✗ XML service test failed: " + e.getMessage());
        }
    }
}