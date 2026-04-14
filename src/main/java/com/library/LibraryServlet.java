package com.library;

import java.io.IOException;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;
import javax.servlet.ServletException;
import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;

public class LibraryServlet extends BaseServlet {

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        try (Connection conn = getConnection()) {
            // Get featured book
            Book featuredBook = getFeaturedBook(conn);
            request.setAttribute("featuredBook", featuredBook);

            // Get similar books
            List<Book> similarBooks = getSimilarBooks(conn, featuredBook != null ? featuredBook.getId() : 0);
            request.setAttribute("similarBooks", similarBooks);

            // Get categories
            List<Category> categories = getCategories(conn);
            request.setAttribute("categories", categories);

            // Get analytics
            Analytics analytics = getAnalytics(conn);
            request.setAttribute("analytics", analytics);

            // Get all books for admin
            List<Book> books = getAllBooks(conn);
            request.setAttribute("books", books);

        } catch (SQLException e) {
            e.printStackTrace();
            request.setAttribute("error", "Database error: " + e.getMessage());
        }

        forwardToJSP(request, response, "/index.jsp");
    }

    private Book getFeaturedBook(Connection conn) throws SQLException {
        String sql = "SELECT * FROM books ORDER BY rating DESC LIMIT 1";
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {
            if (rs.next()) {
                return new Book(
                    rs.getInt("id"),
                    rs.getString("title"),
                    rs.getString("author"),
                    rs.getString("genre"),
                    rs.getString("isbn"),
                    rs.getInt("total"),
                    rs.getInt("available"),
                    rs.getString("description"),
                    rs.getString("cover"),
                    rs.getDouble("rating"),
                    rs.getString("duration"),
                    rs.getString("narrator")
                );
            }
        }
        return null;
    }

    private List<Book> getSimilarBooks(Connection conn, int excludeId) throws SQLException {
        String sql = "SELECT * FROM books WHERE id != ? ORDER BY rating DESC LIMIT 5";
        List<Book> books = new ArrayList<>();
        try (PreparedStatement stmt = conn.prepareStatement(sql)) {
            stmt.setInt(1, excludeId);
            try (ResultSet rs = stmt.executeQuery()) {
                while (rs.next()) {
                    books.add(new Book(
                        rs.getInt("id"),
                        rs.getString("title"),
                        rs.getString("author"),
                        rs.getString("genre"),
                        rs.getString("isbn"),
                        rs.getInt("total"),
                        rs.getInt("available"),
                        rs.getString("description"),
                        rs.getString("cover"),
                        rs.getDouble("rating"),
                        rs.getString("duration"),
                        rs.getString("narrator")
                    ));
                }
            }
        }
        return books;
    }

    private List<Category> getCategories(Connection conn) throws SQLException {
        String sql = "SELECT genre, COUNT(*) as count FROM books GROUP BY genre";
        List<Category> categories = new ArrayList<>();
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {
            while (rs.next()) {
                categories.add(new Category(
                    rs.getString("genre"),
                    "fa-book", // default icon
                    rs.getInt("count")
                ));
            }
        }
        return categories;
    }

    private List<Book> getAllBooks(Connection conn) throws SQLException {
        String sql = "SELECT * FROM books ORDER BY title";
        List<Book> books = new ArrayList<>();
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {
            while (rs.next()) {
                books.add(new Book(
                    rs.getInt("id"),
                    rs.getString("title"),
                    rs.getString("author"),
                    rs.getString("genre"),
                    rs.getString("isbn"),
                    rs.getInt("total"),
                    rs.getInt("available"),
                    rs.getString("description"),
                    rs.getString("cover"),
                    rs.getDouble("rating"),
                    rs.getString("duration"),
                    rs.getString("narrator")
                ));
            }
        }
        return books;
    }

    private Analytics getAnalytics(Connection conn) throws SQLException {
        Analytics analytics = new Analytics();

        // Total books
        String sql = "SELECT SUM(total) as total_books FROM books";
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {
            if (rs.next()) {
                analytics.setTotalBooks(rs.getInt("total_books"));
            }
        }

        // Total members
        sql = "SELECT COUNT(*) as total_members FROM members";
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {
            if (rs.next()) {
                analytics.setTotalMembers(rs.getInt("total_members"));
            }
        }

        // Books issued
        sql = "SELECT COUNT(*) as books_issued FROM issued_books WHERE status = 'issued'";
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {
            if (rs.next()) {
                analytics.setBooksIssued(rs.getInt("books_issued"));
            }
        }

        // Overdue books
        sql = "SELECT COUNT(*) as overdue_books FROM issued_books WHERE status = 'overdue'";
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {
            if (rs.next()) {
                analytics.setOverdueBooks(rs.getInt("overdue_books"));
            }
        }

        return analytics;
    }
}