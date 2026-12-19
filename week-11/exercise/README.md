# Week 11 — Exercise 11: OOP and MVC

## Task
Build a reusable `Model` base class and `ProductModel` child class with validation (Exercise A), organize a mini product catalog into MVC folders (Exercise B), and enforce a view contract using an interface and abstract base class (Exercise C bonus).

## Files
| File | Purpose |
|---|---|
| `model.php` | Base `Model` class with generic prepared-statement CRUD methods |
| `product_model.php` | `ProductModel extends Model` adding validation rules |
| `session11_exercise.php` | Test runner exercising `ProductModel` CRUD and validation exceptions |
| `mvc_app/` | Mini MVC catalog combining Exercise B (MVC routing) and Exercise C (`Renderable` + `BaseView`) |

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Open:
   - `http://localhost/INS3064-24070558/week-11/exercise/session11_exercise.php`
   - `http://localhost/INS3064-24070558/week-11/exercise/mvc_app/index.php`

## What I built
- Generic `Model` class validating column identifiers before dynamically building prepared `INSERT` and `UPDATE` queries.
- `ProductModel` validating non-empty `name`, positive `price`, and non-negative integer `stock`.
- `mvc_app/` with `Renderable` interface, abstract `BaseView`, `ProductListView`, `ProductDetailView`, `ErrorView`, `Product` model, and `ProductController`.

## What I learned
- Validating dynamic column names in base models protects generic CRUD helpers from SQL injection.
- Abstract view base classes let every screen share layout rendering and escaping consistently.

## Problems and how I solved them
- **Zero-setup database initialization:** Both `session11_exercise.php` and `mvc_app/config.php` create their database/table and seed rows automatically if missing.

## Demo video
<Add YouTube link — `INS3064 | W11 | Exercise | OOP and MVC | 24070558`>
