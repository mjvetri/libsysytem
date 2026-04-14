package com.library;

import org.w3c.dom.Document;
import org.w3c.dom.Element;
import org.w3c.dom.NodeList;
import javax.xml.parsers.DocumentBuilder;
import javax.xml.parsers.DocumentBuilderFactory;
import javax.xml.transform.Transformer;
import javax.xml.transform.TransformerFactory;
import javax.xml.transform.dom.DOMSource;
import javax.xml.transform.stream.StreamResult;
import java.io.StringReader;
import java.io.StringWriter;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class XMLService {

    public static class ImportResult {
        private boolean success;
        private int imported;
        private List<String> errors;
        private String message;

        public ImportResult(boolean success, int imported, List<String> errors, String message) {
            this.success = success;
            this.imported = imported;
            this.errors = errors;
            this.message = message;
        }

        // Getters
        public boolean isSuccess() { return success; }
        public int getImported() { return imported; }
        public List<String> getErrors() { return errors; }
        public String getMessage() { return message; }
    }

    public String exportBooksToXML(Connection conn) throws Exception {
        DocumentBuilderFactory docFactory = DocumentBuilderFactory.newInstance();
        DocumentBuilder docBuilder = docFactory.newDocumentBuilder();
        Document doc = docBuilder.newDocument();

        // Root element
        Element rootElement = doc.createElement("library");
        doc.appendChild(rootElement);

        Element booksElement = doc.createElement("books");
        rootElement.appendChild(booksElement);

        // Get books from database
        String sql = "SELECT * FROM books ORDER BY title";
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {

            while (rs.next()) {
                Element book = doc.createElement("book");
                book.setAttribute("id", String.valueOf(rs.getInt("id")));

                book.appendChild(createElement(doc, "title", rs.getString("title")));
                book.appendChild(createElement(doc, "author", rs.getString("author")));
                book.appendChild(createElement(doc, "genre", rs.getString("genre")));
                book.appendChild(createElement(doc, "isbn", rs.getString("isbn")));
                book.appendChild(createElement(doc, "total", String.valueOf(rs.getInt("total"))));
                book.appendChild(createElement(doc, "available", String.valueOf(rs.getInt("available"))));
                book.appendChild(createElement(doc, "description", rs.getString("description")));
                book.appendChild(createElement(doc, "cover", rs.getString("cover")));
                book.appendChild(createElement(doc, "rating", String.valueOf(rs.getDouble("rating"))));
                book.appendChild(createElement(doc, "duration", rs.getString("duration")));
                book.appendChild(createElement(doc, "narrator", rs.getString("narrator")));

                booksElement.appendChild(book);
            }
        }

        return convertDocumentToString(doc);
    }

    public String exportMembersToXML(Connection conn) throws Exception {
        DocumentBuilderFactory docFactory = DocumentBuilderFactory.newInstance();
        DocumentBuilder docBuilder = docFactory.newDocumentBuilder();
        Document doc = docBuilder.newDocument();

        Element rootElement = doc.createElement("library");
        doc.appendChild(rootElement);

        Element membersElement = doc.createElement("members");
        rootElement.appendChild(membersElement);

        String sql = "SELECT * FROM members ORDER BY name";
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {

            while (rs.next()) {
                Element member = doc.createElement("member");
                member.setAttribute("id", String.valueOf(rs.getInt("id")));

                member.appendChild(createElement(doc, "name", rs.getString("name")));
                member.appendChild(createElement(doc, "email", rs.getString("email")));
                member.appendChild(createElement(doc, "phone", rs.getString("phone")));
                member.appendChild(createElement(doc, "address", rs.getString("address")));
                member.appendChild(createElement(doc, "books_issued", String.valueOf(rs.getInt("books_issued"))));
                member.appendChild(createElement(doc, "status", rs.getString("status")));

                membersElement.appendChild(member);
            }
        }

        return convertDocumentToString(doc);
    }

    public String exportPaymentsToXML(Connection conn) throws Exception {
        DocumentBuilderFactory docFactory = DocumentBuilderFactory.newInstance();
        DocumentBuilder docBuilder = docFactory.newDocumentBuilder();
        Document doc = docBuilder.newDocument();

        Element rootElement = doc.createElement("library");
        doc.appendChild(rootElement);

        Element paymentsElement = doc.createElement("payments");
        rootElement.appendChild(paymentsElement);

        String sql = "SELECT * FROM payments ORDER BY created_at DESC";
        try (PreparedStatement stmt = conn.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {

            while (rs.next()) {
                Element payment = doc.createElement("payment");
                payment.setAttribute("id", String.valueOf(rs.getInt("id")));

                payment.appendChild(createElement(doc, "transaction_id", rs.getString("transaction_id")));
                payment.appendChild(createElement(doc, "user_id", String.valueOf(rs.getInt("user_id"))));
                payment.appendChild(createElement(doc, "amount", String.valueOf(rs.getDouble("amount"))));
                payment.appendChild(createElement(doc, "payment_method", rs.getString("payment_method")));
                payment.appendChild(createElement(doc, "description", rs.getString("description")));
                payment.appendChild(createElement(doc, "status", rs.getString("status")));
                payment.appendChild(createElement(doc, "created_at", rs.getString("created_at")));

                paymentsElement.appendChild(payment);
            }
        }

        return convertDocumentToString(doc);
    }

    public ImportResult importBooksFromXML(String xmlContent, Connection conn) {
        List<String> errors = new ArrayList<>();
        int imported = 0;

        try {
            DocumentBuilderFactory dbFactory = DocumentBuilderFactory.newInstance();
            DocumentBuilder dBuilder = dbFactory.newDocumentBuilder();
            Document doc = dBuilder.parse(new StringReader(xmlContent));

            NodeList bookNodes = doc.getElementsByTagName("book");

            for (int i = 0; i < bookNodes.getLength(); i++) {
                Element bookElement = (Element) bookNodes.item(i);

                try {
                    String title = getElementValue(bookElement, "title");
                    String author = getElementValue(bookElement, "author");
                    String genre = getElementValue(bookElement, "genre");
                    String isbn = getElementValue(bookElement, "isbn");
                    int total = Integer.parseInt(getElementValue(bookElement, "total"));
                    int available = Integer.parseInt(getElementValue(bookElement, "available"));
                    String description = getElementValue(bookElement, "description");
                    String cover = getElementValue(bookElement, "cover");
                    double rating = Double.parseDouble(getElementValue(bookElement, "rating"));
                    String duration = getElementValue(bookElement, "duration");
                    String narrator = getElementValue(bookElement, "narrator");

                    String sql = "INSERT INTO books (title, author, genre, isbn, total, available, description, cover, rating, duration, narrator) " +
                                "VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) " +
                                "ON DUPLICATE KEY UPDATE " +
                                "title=VALUES(title), author=VALUES(author), genre=VALUES(genre), " +
                                "total=VALUES(total), available=VALUES(available), description=VALUES(description), " +
                                "cover=VALUES(cover), rating=VALUES(rating), duration=VALUES(duration), narrator=VALUES(narrator)";

                    try (PreparedStatement stmt = conn.prepareStatement(sql)) {
                        stmt.setString(1, title);
                        stmt.setString(2, author);
                        stmt.setString(3, genre);
                        stmt.setString(4, isbn);
                        stmt.setInt(5, total);
                        stmt.setInt(6, available);
                        stmt.setString(7, description);
                        stmt.setString(8, cover);
                        stmt.setDouble(9, rating);
                        stmt.setString(10, duration);
                        stmt.setString(11, narrator);

                        if (stmt.executeUpdate() > 0) {
                            imported++;
                        }
                    }
                } catch (Exception e) {
                    errors.add("Error importing book: " + e.getMessage());
                }
            }

        } catch (Exception e) {
            return new ImportResult(false, 0, errors, "XML parsing error: " + e.getMessage());
        }

        String message = "Imported " + imported + " books successfully";
        if (!errors.isEmpty()) {
            message += " with " + errors.size() + " errors";
        }

        return new ImportResult(true, imported, errors, message);
    }

    public String generatePaymentReceiptXML(String transactionId, Connection conn) throws Exception {
        String sql = "SELECT * FROM payments WHERE transaction_id = ?";
        try (PreparedStatement stmt = conn.prepareStatement(sql)) {
            stmt.setString(1, transactionId);
            try (ResultSet rs = stmt.executeQuery()) {
                if (!rs.next()) {
                    return null;
                }

                DocumentBuilderFactory docFactory = DocumentBuilderFactory.newInstance();
                DocumentBuilder docBuilder = docFactory.newDocumentBuilder();
                Document doc = docBuilder.newDocument();

                Element receipt = doc.createElement("payment_receipt");
                doc.appendChild(receipt);

                receipt.appendChild(createElement(doc, "transaction_id", rs.getString("transaction_id")));
                receipt.appendChild(createElement(doc, "amount", String.valueOf(rs.getDouble("amount"))));
                receipt.appendChild(createElement(doc, "payment_method", rs.getString("payment_method")));
                receipt.appendChild(createElement(doc, "description", rs.getString("description")));
                receipt.appendChild(createElement(doc, "status", rs.getString("status")));
                receipt.appendChild(createElement(doc, "date", rs.getString("created_at")));

                // Add library info
                Element library = doc.createElement("library");
                library.appendChild(createElement(doc, "name", "Central Library"));
                library.appendChild(createElement(doc, "address", "123 Library Street, City, State"));
                receipt.appendChild(library);

                return convertDocumentToString(doc);
            }
        }
    }

    private Element createElement(Document doc, String name, String value) {
        Element element = doc.createElement(name);
        element.appendChild(doc.createTextNode(value != null ? value : ""));
        return element;
    }

    private String getElementValue(Element parent, String tagName) {
        NodeList nodes = parent.getElementsByTagName(tagName);
        if (nodes.getLength() > 0) {
            return nodes.item(0).getTextContent();
        }
        return "";
    }

    private String convertDocumentToString(Document doc) throws Exception {
        TransformerFactory transformerFactory = TransformerFactory.newInstance();
        Transformer transformer = transformerFactory.newTransformer();
        transformer.setOutputProperty("indent", "yes");
        transformer.setOutputProperty("{http://xml.apache.org/xslt}indent-amount", "2");

        StringWriter writer = new StringWriter();
        transformer.transform(new DOMSource(doc), new StreamResult(writer));
        return writer.toString();
    }
}