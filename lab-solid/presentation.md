---
marp: true
theme: default
paginate: true
style: |
  section {
    font-size: 25px;
  }
---

<!-- _class: lead -->

# SOLID Principles

### Building Maintainable Software

<br>

**Presented by:** Mounir Maimouni

**Supervised by:** E-serraj Fouad

---


# Plan

- Introduction to software design
- What SOLID means
- Common design problems
- The five principles
- Benefits and conclusion

<!-- notes:

In this slide, I will show the main parts of my presentation.

First, I will introduce SOLID and explain the problems it can help with.

Then, I will present each principle, its benefits, and my conclusion.
-->

---

# Introduction

<!-- notes:
In this slide, I will introduce the idea of software design.

Object-oriented programming helps us organize software with classes and objects.

Good design helps a team build and improve an application over time.
-->

Software design helps us organize the parts of an application. In object-oriented programming, we use classes and objects to build these parts.

---

# What Is SOLID?

<!-- notes:
In this slide, I will explain what the word SOLID means.

It is a group of five design principles for object-oriented software.

Each letter names one principle that can guide our design choices.
-->

SOLID is the name for five principles used in object-oriented software design.

- **S**ingle Responsibility Principle
- **O**pen/Closed Principle
- **L**iskov Substitution Principle
- **I**nterface Segregation Principle
- **D**ependency Inversion Principle

---


# The Problem

<!-- notes:
In this slide, I will describe problems that can happen with poor design.

Code can become hard to understand, and classes can depend too much on each other.

As a result, a small change may cause problems in other parts of the application.
-->

### Complex Code

When code is poorly organized, it becomes difficult to understand.

### Tight Coupling

Classes depend too much on each other, making changes difficult.

### Difficult Maintenance

Fixing or modifying one feature can affect other parts of the application.


---

# The Solution: SOLID

<!-- notes:
In this slide, I will give a short overview of the five principles.

Together, they offer simple ideas for organizing classes and their connections.

Next, I will explain each principle with a short example.
-->

SOLID offers five guidelines for organizing software and reducing design problems.

- **SRP:** One responsibility per class.
- **OCP:** Extend without constantly modifying existing code.
- **LSP:** Subtypes should respect their parent contracts.
- **ISP:** Use small and focused interfaces.
- **DIP:** Depend on abstractions, not concrete implementations.

---

# SRP — Single Responsibility Principle

<!-- notes:
In this slide, I will talk about the Single Responsibility Principle.

A class is easier to manage when it has one clear job.

For example, task management and email sending can be handled by separate classes.
-->

### Definition

A class should have one responsibility and one main reason to change.

### Example

A class responsible for managing tasks should not also handle email sending and file storage.

---

# OCP — Open/Closed Principle

<!-- notes:

In this slide, I will explain the Open/Closed Principle.

We should be able to add a feature without changing stable parts again and again.

For example, a new notification method can be added while keeping the main logic.
-->

### Definition

Software entities should be open for extension but closed for modification.

### Example

We can add a new notification method without rewriting the existing notification logic.

---

# LSP — Liskov Substitution Principle

<!-- notes:

In this slide, I will explain the Liskov Substitution Principle.

A replacement type should work as people expect from the original type.

This helps different implementations work safely in the same part of a program.
-->

### Definition

A subtype should be replaceable by its parent type without breaking the expected behavior.

### Example

Any payment implementation should respect the expected payment behavior when used in place of the parent type or contract.

---

# ISP — Interface Segregation Principle

<!-- notes:

In this slide, I will talk about the Interface Segregation Principle.

An interface should describe a small set of related actions.

Then, a class only needs to support the actions it really uses.
-->

### Definition

Classes should not be forced to implement methods they don't need.

### Why?

Small and focused interfaces make implementations simpler and more flexible.

### Example

Instead of one large interface with many unrelated methods, we can create separate interfaces for different responsibilities.

---

# DIP — Dependency Inversion Principle

<!-- notes:
In this slide, I will explain the Dependency Inversion Principle.

A service should use an interface instead of relying on one specific tool.

This makes it easier to replace that tool when the needs of the program change.
-->

### Definition

High-level modules should depend on abstractions, not concrete implementations.

### Why?

This reduces coupling and allows implementations to be changed more easily.

### Example

A TaskService should depend on a repository interface instead of directly depending on a JSON repository.

---

# Advantages of SOLID

<!-- notes:
In this slide, I will summarize some benefits of using SOLID.

Clear responsibilities and simpler connections make code easier to work with.

These ideas also help us test parts and add features with more confidence.
-->

### Maintainability

Code becomes easier to understand, modify and maintain.

### Flexibility

Implementations can be replaced with fewer changes.

### Reusability

Components can be reused in different parts of the application.

### Testability

Components can be tested independently.

### Extensibility

New features can be added more easily.

---

<!-- _class: lead -->

# Conclusion

<!-- notes:
In this slide, I will conclude my presentation about SOLID.
These principles are useful guidelines for designing object-oriented software.
We can use them to make code clearer and easier to change over time.
-->

SOLID helps us build software that is:

- Easier to maintain
- Easier to extend
- Better organized

<br>

### Better Design • Better Code • Better Software

**SOLID = Quality & Maintainability**
