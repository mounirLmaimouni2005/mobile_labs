---
marp: true
theme: default
paginate: true
style: |
  section {
    font-size: 25px;
  }
  section.cover .cover-logos {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    flex-wrap: wrap;
    gap: clamp(12px, 2vw, 24px);
    width: min(92%, 36rem);
    margin: 0.4em 0 0.9em;
  }
  section.cover .cover-logo {
    display: block;
    box-sizing: border-box;
    height: clamp(64px, 10vh, 78px);
    width: auto;
    max-width: 44%;
    object-fit: contain;
    padding: 8px 14px;
    background: #fff;
    border: 1px solid rgba(25, 50, 75, 0.12);
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(25, 50, 75, 0.12);
    transition: transform 180ms ease, box-shadow 180ms ease;
  }
  section.cover .cover-logo:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(25, 50, 75, 0.16);
  }
  @media (prefers-reduced-motion: reduce) {
    section.cover .cover-logo {
      transition: none;
    }
  }
---
<!-- _class: lead cover -->


<div class="cover-logos">
  <img class="cover-logo" src="assets/ofppt-logo.png" alt="OFPPT logo">
  <img class="cover-logo" src="assets/solicode-logo.png" alt="Solicode logo">
</div>

# SOLID Principles

### Building Maintainable Software

<br>



<br>

**Presented by:** Mounir Maimouni

**Supervised by:** E-serraj Fouad

<br>

### SRP single responsibility principle
### ocp open/closed principle

---

# Plan

- Introduction
- What Is SOLID?
- The Problem
- The Five SOLID Principles
- Advantages
- Conclusion

<!-- notes:
In this slide, I will present the main parts of my presentation.

First, I will introduce SOLID and the problems it helps us solve.

Then, I will present the five principles, their advantages, and my conclusion.
-->

---

# Introduction

- Object-Oriented Programming
- Software Design
- Code Quality

<!-- notes:
In this slide, I will introduce the SOLID principles.

SOLID is related to Object-Oriented Programming and software design.

These principles help us write cleaner and better-organized code.
-->

---

# What Is SOLID?

SOLID represents five principles of Object-Oriented Software Design.

- **S** — Single Responsibility Principle
- **O** — Open/Closed Principle
- **L** — Liskov Substitution Principle
- **I** — Interface Segregation Principle
- **D** — Dependency Inversion Principle

<!-- notes:
In this slide, I will explain what SOLID means.

It represents five principles used in Object-Oriented Software Design.

Each principle helps us improve the way we organize our code.
-->

---

# The Problem

### Complex Code

Code becomes difficult to understand.

### Tight Coupling

Classes depend too much on each other.

### Difficult Maintenance

Small changes can affect other parts of the application.

<!-- notes:
In this slide, I will present some common software design problems.

Poorly organized code can be difficult to understand and change.

These problems can make application maintenance more difficult.
-->

---

# The Five SOLID Principles

- **SRP — Single Responsibility:** One class, one responsibility.
- **OCP — Open/Closed:** Add new features without changing existing code.
- **LSP — Liskov Substitution:** Subtypes should respect expected behavior.
- **ISP — Interface Segregation:** Use small and focused interfaces.
- **DIP — Dependency Inversion:** Depend on abstractions, not implementations.

<!-- notes:
In this slide, I will introduce the five SOLID principles.

Each principle provides a different idea for improving software design.

Later, we can understand these principles better through code.
-->

---

# Advantages of SOLID

- **Maintainability** — Easier to understand and modify.
- **Flexibility** — Easier to change implementations.
- **Reusability** — Reuse components in different parts.
- **Testability** — Test components independently.
- **Extensibility** — Add new features more easily.

<!-- notes:
In this slide, I will present the main advantages of SOLID.

These principles help us organize, test and modify our code.

They also make it easier to add new features in the future.
-->

---

<!-- _class: lead -->

# Conclusion

- Better Code Organization
- Easier Maintenance
- Flexible Software

<!-- notes:
In this slide, I will conclude my presentation about SOLID.

These principles help us build better-organized software.

They make our code easier to maintain and extend over time.
-->
