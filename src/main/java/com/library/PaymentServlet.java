package com.library;

import java.io.IOException;
import java.sql.Connection;
import java.sql.SQLException;
import java.util.List;
import javax.servlet.ServletException;
import javax.servlet.http.HttpServlet;
import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;
import javax.servlet.http.HttpSession;

public class PaymentServlet extends BaseServlet {

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        HttpSession session = request.getSession();
        Integer memberId = (Integer) session.getAttribute("memberId");

        if (memberId == null) {
            memberId = 1001; // Default member for demo
        }

        try (Connection conn = getConnection()) {
            PaymentService paymentService = new PaymentService();

            // Get fine data
            PaymentService.FineData fineData = paymentService.calculateOverdueFines(memberId, conn);
            request.setAttribute("fineData", fineData);

            // Get payment history
            List<Payment> paymentHistory = paymentService.getPaymentHistory(memberId, conn);
            request.setAttribute("paymentHistory", paymentHistory);

        } catch (SQLException e) {
            e.printStackTrace();
            request.setAttribute("error", "Database error: " + e.getMessage());
        }

        forwardToJSP(request, response, "/payment.jsp");
    }

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String action = request.getParameter("action");

        if ("pay_fine".equals(action)) {
            handleFinePayment(request, response);
        } else {
            response.sendRedirect("payment");
        }
    }

    private void handleFinePayment(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        HttpSession session = request.getSession();
        Integer memberId = (Integer) session.getAttribute("memberId");

        if (memberId == null) {
            memberId = 1001; // Default member for demo
        }

        try {
            double amount = Double.parseDouble(request.getParameter("amount"));
            String paymentMethod = request.getParameter("payment_method");

            PaymentService paymentService = new PaymentService();
            try (Connection conn = getConnection()) {
                PaymentService.PaymentResult result = paymentService.payFine(memberId, amount, paymentMethod, conn);

                if (result.isSuccess()) {
                    session.setAttribute("successMessage", "Payment successful! Transaction ID: " + result.getTransactionId());
                } else {
                    session.setAttribute("errorMessage", result.getMessage());
                }
            }
        } catch (NumberFormatException e) {
            session.setAttribute("errorMessage", "Invalid payment amount");
        } catch (SQLException e) {
            e.printStackTrace();
            session.setAttribute("errorMessage", "Database error occurred");
        }

        response.sendRedirect("payment");
    }
}