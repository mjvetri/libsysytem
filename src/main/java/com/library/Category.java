package com.library;

public class Category {
    private String name;
    private String icon;
    private int count;

    public Category(String name, String icon, int count) {
        this.name = name;
        this.icon = icon;
        this.count = count;
    }

    // Getters
    public String getName() { return name; }
    public String getIcon() { return icon; }
    public int getCount() { return count; }
}