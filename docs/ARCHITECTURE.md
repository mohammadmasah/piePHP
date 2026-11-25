# Architecture

## Overview

PiePHP uses a small MVC architecture:

- Model: database entities and ORM behavior
- View: HTML templates
- Controller: request coordination
- Core: routing, database access, Entity and ORM infrastructure

## Request flow

```mermaid
flowchart LR
    Browser --> Apache[Apache or Nginx]
    Apache --> Entry[backend/index.php]
    Entry --> Core[Core]
    Core --> Router[Router]
    Router --> Controller
    Controller --> Model
    Model --> ORM
    ORM --> Database[MySQL through PDO]
    Controller --> View
    View --> Browser
```
