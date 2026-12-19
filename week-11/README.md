# Week 11 — Programming Techniques (OOP & MVC)

## Overview
This week introduces Object-Oriented Programming (OOP) and the Model–View–Controller (MVC) architectural pattern in PHP: inheritance, abstract classes, interfaces, the Singleton database pattern, front-controller routing, and automatic class loading with `spl_autoload_register()`.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 11 — ProductModel, MVC Mini App & Renderable Views | [exercise/](exercise/) | <Add YouTube link> |
| Homework 11 — Contact Manager (OOP + MVC) | [homework/contact_manager/](homework/contact_manager/) | <Add YouTube link> |

## Key Takeaways
1. Separating data access (Model), request handling (Controller), and HTML presentation (View) keeps growing web apps organized and testable.
2. Using a Singleton `Database` class ensures a single PDO connection is shared throughout each HTTP request.
3. PSR-style namespaces combined with `spl_autoload_register()` remove manual `require` chains for classes.
