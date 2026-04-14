package com.library;

import java.sql.Timestamp;

public class Payment {
    private int id;
    private String transactionId;
    private int userId;
    private double amount;
    private String paymentMethod;
    private String description;
    private String status;
    private Timestamp createdAt;

    public Payment(int id, String transactionId, int userId, double amount,
                  String paymentMethod, String description, String status, Timestamp createdAt) {
        this.id = id;
        this.transactionId = transactionId;
        this.userId = userId;
        this.amount = amount;
        this.paymentMethod = paymentMethod;
        this.description = description;
        this.status = status;
        this.createdAt = createdAt;
    }

    // Getters
    public int getId() { return id; }
    public String getTransactionId() { return transactionId; }
    public int getUserId() { return userId; }
    public double getAmount() { return amount; }
    public String getPaymentMethod() { return paymentMethod; }
    public String getDescription() { return description; }
    public String getStatus() { return status; }
    public Timestamp getCreatedAt() { return createdAt; }
}