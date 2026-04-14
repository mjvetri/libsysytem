package com.library;

import java.io.IOException;
import java.io.PrintWriter;
import java.sql.Connection;
import java.sql.SQLException;
import javax.servlet.ServletException;
import javax.servlet.http.HttpServlet;
import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;

public class XMLServlet extends BaseServlet {

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String action = request.getParameter("action");

        try (Connection conn = getConnection()) {
            XMLService xmlService = new XMLService();

            if ("export_books".equals(action)) {
                exportBooksXML(xmlService, conn, response);
            } else if ("export_members".equals(action)) {
                exportMembersXML(xmlService, conn, response);
            } else if ("export_payments".equals(action)) {
                exportPaymentsXML(xmlService, conn, response);
            } else if ("receipt".equals(action)) {
                generateReceiptXML(xmlService, conn, request, response);
            } else {
                // Show XML management page
                forwardToJSP(request, response, "/xml_management.jsp");
            }

        } catch (Exception e) {
            e.printStackTrace();
            response.sendError(HttpServletResponse.SC_INTERNAL_SERVER_ERROR, "Error processing XML request");
        }
    }

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String action = request.getParameter("action");

        if ("import_books".equals(action)) {
            handleBookImport(request, response);
        } else {
            response.sendRedirect("xml");
        }
    }

    private void exportBooksXML(XMLService xmlService, Connection conn, HttpServletResponse response) throws Exception {
        String xmlContent = xmlService.exportBooksToXML(conn);

        response.setContentType("application/xml");
        response.setHeader("Content-Disposition", "attachment; filename=\"library_books_" +
                          java.time.LocalDate.now() + ".xml\"");

        PrintWriter out = response.getWriter();
        out.print(xmlContent);
    }

    private void exportMembersXML(XMLService xmlService, Connection conn, HttpServletResponse response) throws Exception {
        String xmlContent = xmlService.exportMembersToXML(conn);

        response.setContentType("application/xml");
        response.setHeader("Content-Disposition", "attachment; filename=\"library_members_" +
                          java.time.LocalDate.now() + ".xml\"");

        PrintWriter out = response.getWriter();
        out.print(xmlContent);
    }

    private void exportPaymentsXML(XMLService xmlService, Connection conn, HttpServletResponse response) throws Exception {
        String xmlContent = xmlService.exportPaymentsToXML(conn);

        response.setContentType("application/xml");
        response.setHeader("Content-Disposition", "attachment; filename=\"library_payments_" +
                          java.time.LocalDate.now() + ".xml\"");

        PrintWriter out = response.getWriter();
        out.print(xmlContent);
    }

    private void generateReceiptXML(XMLService xmlService, Connection conn, HttpServletRequest request, HttpServletResponse response) throws Exception {
        String transactionId = request.getParameter("transaction_id");
        String xmlContent = xmlService.generatePaymentReceiptXML(transactionId, conn);

        if (xmlContent == null) {
            response.sendError(HttpServletResponse.SC_NOT_FOUND, "Transaction not found");
            return;
        }

        response.setContentType("application/xml");
        response.setHeader("Content-Disposition", "attachment; filename=\"receipt_" + transactionId + ".xml\"");

        PrintWriter out = response.getWriter();
        out.print(xmlContent);
    }

    private void handleBookImport(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        // In a real implementation, handle file upload
        // For now, redirect back to XML management
        response.sendRedirect("xml");
    }
}