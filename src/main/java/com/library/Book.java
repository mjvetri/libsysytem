package com.library;

public class Book {
    private int id;
    private String title;
    private String author;
    private String genre;
    private String isbn;
    private int total;
    private int available;
    private String description;
    private String cover;
    private double rating;
    private String duration;
    private String narrator;

    // Constructors
    public Book() {}

    public Book(int id, String title, String author, String genre, String isbn,
                int total, int available, String description, String cover,
                double rating, String duration, String narrator) {
        this.id = id;
        this.title = title;
        this.author = author;
        this.genre = genre;
        this.isbn = isbn;
        this.total = total;
        this.available = available;
        this.description = description;
        this.cover = cover;
        this.rating = rating;
        this.duration = duration;
        this.narrator = narrator;
    }

    // Getters and Setters
    public int getId() { return id; }
    public void setId(int id) { this.id = id; }

    public String getTitle() { return title; }
    public void setTitle(String title) { this.title = title; }

    public String getAuthor() { return author; }
    public void setAuthor(String author) { this.author = author; }

    public String getGenre() { return genre; }
    public void setGenre(String genre) { this.genre = genre; }

    public String getIsbn() { return isbn; }
    public void setIsbn(String isbn) { this.isbn = isbn; }

    public int getTotal() { return total; }
    public void setTotal(int total) { this.total = total; }

    public int getAvailable() { return available; }
    public void setAvailable(int available) { this.available = available; }

    public String getDescription() { return description; }
    public void setDescription(String description) { this.description = description; }

    public String getCover() { return cover; }
    public void setCover(String cover) { this.cover = cover; }

    public double getRating() { return rating; }
    public void setRating(double rating) { this.rating = rating; }

    public String getDuration() { return duration; }
    public void setDuration(String duration) { this.duration = duration; }

    public String getNarrator() { return narrator; }
    public void setNarrator(String narrator) { this.narrator = narrator; }
}