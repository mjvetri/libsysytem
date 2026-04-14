package com.library;

import java.io.IOException;
import java.sql.*;
import javax.servlet.ServletException;
import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;
import javax.servlet.http.HttpSession;

public class AdminServlet extends BaseServlet {

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String action = request.getParameter("action");

        if ("login".equals(action)) {
            handleLogin(request, response);
        } else if ("logout".equals(action)) {
            handleLogout(request, response);
        } else if ("saveBook".equals(action)) {
            handleSaveBook(request, response);
        } else if ("deleteBook".equals(action)) {
            handleDeleteBook(request, response);
        } else {
            response.sendRedirect("index.jsp");
        }
    }

    private void handleLogin(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String username = request.getParameter("username");
        String password = request.getParameter("password");

        // Simple authentication (in production, use proper authentication)
        if ("admin".equals(username) && "admin123".equals(password)) {
            HttpSession session = request.getSession();
            session.setAttribute("adminLoggedIn", true);
            session.setAttribute("adminUsername", username);
            response.sendRedirect("index.jsp");
        } else {
            request.setAttribute("loginError", "Invalid username or password");
            request.getRequestDispatcher("/index.jsp").forward(request, response);
        }
    }

    private void handleLogout(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        HttpSession session = request.getSession();
        session.invalidate();
        response.sendRedirect("index.jsp");
    }

    private void handleSaveBook(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        HttpSession session = request.getSession();
        if (session.getAttribute("adminLoggedIn") == null) {
            response.sendRedirect("index.jsp");
            return;
        }

        try (Connection conn = getConnection()) {
            String bookId = request.getParameter("bookId");
            String title = request.getParameter("title");
            String author = request.getParameter("author");
            String genre = request.getParameter("genre");
            String isbn = request.getParameter("isbn");
            int total = Integer.parseInt(request.getParameter("total"));
            int available = Integer.parseInt(request.getParameter("available"));
            String description = request.getParameter("description");
            String cover = request.getParameter("cover");

            if (bookId == null || bookId.isEmpty()) {
                // Insert new book
                String sql = "INSERT INTO books (title, author, genre, isbn, total, available, description, cover, rating, duration, narrator) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0.0, '', '')";
                try (PreparedStatement stmt = conn.prepareStatement(sql)) {
                    stmt.setString(1, title);
                    stmt.setString(2, author);
                    stmt.setString(3, genre);
                    stmt.setString(4, isbn);
                    stmt.setInt(5, total);
                    stmt.setInt(6, available);
                    stmt.setString(7, description);
                    stmt.setString(8, cover);
                    stmt.executeUpdate();
                }
            } else {
                // Update existing book
                String sql = "UPDATE books SET title=?, author=?, genre=?, isbn=?, total=?, available=?, description=?, cover=? WHERE id=?";
                try (PreparedStatement stmt = conn.prepareStatement(sql)) {
                    stmt.setString(1, title);
                    stmt.setString(2, author);
                    stmt.setString(3, genre);
                    stmt.setString(4, isbn);
                    stmt.setInt(5, total);
                    stmt.setInt(6, available);
                    stmt.setString(7, description);
                    stmt.setString(8, cover);
                    stmt.setInt(9, Integer.parseInt(bookId));
                    stmt.executeUpdate();
                }
            }

        } catch (SQLException e) {
            e.printStackTrace();
            request.setAttribute("error", "Database error: " + e.getMessage());
        }

        response.sendRedirect("index.jsp");
    }

    private void handleDeleteBook(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        HttpSession session = request.getSession();
        if (session.getAttribute("adminLoggedIn") == null) {
            response.sendRedirect("index.jsp");
            return;
        }

        String bookId = request.getParameter("bookId");

        try (Connection conn = getConnection()) {
            String sql = "DELETE FROM books WHERE id = ?";
            try (PreparedStatement stmt = conn.prepareStatement(sql)) {
                stmt.setInt(1, Integer.parseInt(bookId));
                stmt.executeUpdate();
            }
        } catch (SQLException e) {
            e.printStackTrace();
            request.setAttribute("error", "Database error: " + e.getMessage());
        }

        response.sendRedirect("index.jsp");
    }
}