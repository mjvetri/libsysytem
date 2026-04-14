# Library Management System - JSP/Servlet Implementation

This is a Java web application that implements a Library Management System using JSP and Servlets.

## Prerequisites

- Java 11 or higher
- Apache Maven (download from https://maven.apache.org/download.cgi)
- MySQL Server
- Apache Tomcat 9 or higher (download from https://tomcat.apache.org/)

## Setup Instructions

### 1. Install Prerequisites

1. **Java 11+**: Download and install from https://adoptium.net/
2. **Apache Maven**: Download and extract to a folder, add `bin` to PATH
3. **MySQL Server**: Download and install from https://dev.mysql.com/downloads/mysql/
4. **Apache Tomcat**: Download and extract to a folder

### 2. Dependencies (Manual Setup if Maven not available)

If you cannot use Maven, download these JAR files and place them in the `lib` directory:

1. **Servlet API**: Download `javax.servlet-api-4.0.1.jar` from Maven Central
2. **JSP API**: Download `javax.servlet.jsp-api-2.3.3.jar` from Maven Central  
3. **JSTL**: Download `jstl-1.2.jar` from Maven Central
4. **MySQL Connector**: Download `mysql-connector-java-8.0.33.jar` from Maven Central
5. **Jackson Core**: Download `jackson-databind-2.15.2.jar` and its dependencies

### 3. Database Setup

1. Start MySQL Server
2. Create a database and run the SQL scripts:
   ```sql
   mysql -u root -p < database.sql
   mysql -u root -p < database_payments_java.sql
   ```

### 4. Build the Application

**Using Maven (recommended):**
```bash
mvn clean compile
mvn clean package
```

**Using build script (Windows):**
```bash
build.bat compile
build.bat package
```

This will create a WAR file in the `target` directory.

### 5. Deploy to Tomcat

1. Copy the generated WAR file (`library-management-1.0-SNAPSHOT.war`) to Tomcat's `webapps` directory
2. Start Tomcat by running `bin/startup.bat` (Windows) or `bin/startup.sh` (Linux/Mac)
3. Access the application at: `http://localhost:8080/library-management-1.0-SNAPSHOT/`

## Features

- **Public Features:**
  - Browse featured books
  - Search books by title, author, or genre
  - View book categories
  - View book details

- **Admin Features:**
  - Login to admin panel (username: admin, password: admin123)
  - Manage books (add, edit, delete)
  - View library analytics
  - Manage members and issued books
  - **Payment Management:** Fine collection, payment processing, transaction history
  - **XML Data Management:** Export/import data, generate receipts, data migration

- **Payment Module:**
  - Automatic fine calculation ($0.50 per day overdue)
  - Multiple payment methods (Credit Card, PayPal, Bank Transfer, etc.)
  - Payment processing with transaction tracking
  - Payment history and receipts
  - Integration with overdue book management

- **XML Module:**
  - Export library data (books, members, payments) to XML format
  - Import books from XML with duplicate handling
  - Generate XML payment receipts
  - Data backup and migration support
  - Standards-compliant XML structure

## Project Structure

```
src/
├── main/
│   ├── java/
│   │   └── com/library/
│   │       ├── BaseServlet.java
│   │       ├── LibraryServlet.java
│   │       ├── AdminServlet.java
│   │       ├── PaymentServlet.java
│   │       ├── XMLServlet.java
│   │       ├── Book.java
│   │       ├── Category.java
│   │       ├── Analytics.java
│   │       ├── Payment.java
│   │       ├── PaymentService.java
│   │       └── XMLService.java
│   └── webapp/
│       ├── index.jsp
│       ├── payment.jsp
│       ├── xml_management.jsp
│       ├── styles.css
│       └── WEB-INF/
│           └── web.xml
├── database.sql
├── database_payments_java.sql
└── pom.xml
```

## Technologies Used

- Java 11
- JSP (JavaServer Pages)
- Servlet API 4.0
- MySQL Database
- Maven for build management
- JSTL for JSP templating
- HTML5, CSS3, JavaScript for frontend

## Database Schema

The application uses MySQL with the following tables:
- `books` - Book inventory
- `members` - Library members
- `issued_books` - Book lending records
- `payments` - Payment transactions and fine records

## Security Note

This implementation uses simple authentication for demonstration purposes. In a production environment, implement proper security measures including:
- Password hashing
- Session management
- Input validation
- SQL injection prevention (already implemented with PreparedStatements)
- HTTPS