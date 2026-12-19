# Week 06 — Database Design

## Overview
This week applies Entity-Relationship (ER) modeling, relationship cardinalities (1:N, M:N, self-referencing), junction tables with composite keys, indexes, and normalization rules (1NF, 2NF, 3NF) to eliminate redundancy and anomalies.

## Assignments

| Assignment | Folder | Demo Video |
|---|---|---|
| Exercise 06 — Blog, E-commerce & 3NF Normalization | [exercise/](exercise/) | <Add YouTube link> |
| Homework 06 — Online Bookstore ERD & Schema | [homework/](homework/) | <Add YouTube link> |

## Key Takeaways
1. Many-to-many relationships are always resolved with a junction table holding foreign keys to both parent entities.
2. Snapshot columns such as `order_items.unit_price` preserve historical accuracy when catalog prices change later.
3. Moving repeated entity attributes (like instructor details) into their own tables satisfies 2NF and 3NF and prevents update anomalies.
