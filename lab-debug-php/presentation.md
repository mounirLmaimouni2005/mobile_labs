---
marp: true
theme: default
paginate: false
---

<style>
section.cover {
  box-sizing: border-box;
  width: 1280px;
  height: 720px;
  padding: 42px 72px 32px;
  overflow: hidden;
  position: relative;
  color: #f2f5f2;
  background-color: #101413;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.018) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.018) 1px, transparent 1px);
  background-size: 40px 40px;
  font-family: "Aptos", "Segoe UI", sans-serif;
}

section.cover::before {
  content: "";
  position: absolute;
  inset: 14px;
  border: 1px solid rgba(219, 231, 221, 0.08);
  pointer-events: none;
}

section.cover > p:first-of-type {
  position: absolute;
  top: 42px;
  left: 72px;
  margin: 0;
}

section.cover img[alt="Solicode Tanger"] {
  display: block;
  width: 178px;
  height: auto;
  margin: 0;
}

section.cover > p:nth-of-type(2) {
  position: absolute;
  top: 49px;
  right: 72px;
  margin: 0;
  color: #a4b0a8;
  font-size: 13px;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

section.cover > p:nth-of-type(3) {
  position: absolute;
  top: 179px;
  left: 72px;
  margin: 0;
  color: #8bd1a2;
  font-family: "Cascadia Code", "Consolas", monospace;
  font-size: 14px;
  letter-spacing: 0.12em;
}

section.cover h1 {
  position: relative;
  z-index: 1;
  margin: 0;
  color: #f5f7f5;
  font-size: 76px;
  font-weight: 750;
  letter-spacing: -0.065em;
  line-height: 0.98;
}

section.cover h1:first-of-type {
  margin-top: 178px;
  color: #83d09d;
  font-size: 68px;
}

section.cover h1:nth-of-type(2) {
  width: 610px;
  padding-bottom: 20px;
  border-bottom: 2px solid #77c68f;
}

section.cover > p:nth-of-type(4) {
  margin: 19px 0 0;
  color: #c0c9c2;
  font-size: 22px;
}

section.cover table {
  width: 560px;
  margin: 26px 0 0;
  border: 0;
  border-collapse: collapse;
  background: transparent;
  font-size: 16px;
}

section.cover thead,
section.cover tbody,
section.cover tr,
section.cover th,
section.cover td {
  border: 0 !important;
  background: transparent !important;
}

section.cover th {
  padding: 0 34px 7px 0;
  color: #8c9990;
  font-size: 11px;
  font-weight: 500;
  letter-spacing: 0.13em;
  text-align: left;
  text-transform: uppercase;
}

section.cover td {
  padding: 0 34px 0 0;
  color: #edf1ed;
  font-weight: 600;
}

section.cover pre {
  position: absolute;
  top: 236px;
  right: 72px;
  box-sizing: border-box;
  width: 350px;
  margin: 0;
  padding: 24px 22px;
  border: 1px solid #303a34;
  border-radius: 8px;
  background: rgba(15, 20, 18, 0.94);
  box-shadow: 0 18px 48px rgba(0, 0, 0, 0.18);
  color: #cbd4cd;
  font-family: "Cascadia Code", "Consolas", monospace;
  font-size: 13px;
  line-height: 1.85;
  white-space: pre-wrap;
}

section.cover pre code {
  color: inherit;
}

section.cover pre::before {
  content: "student-report.php";
  display: block;
  margin: -5px 0 15px;
  padding-bottom: 12px;
  border-bottom: 1px solid #29312d;
  color: #8c9990;
  font-size: 11px;
}

section.cover pre::after {
  content: "";
  position: absolute;
  top: 195px;
  left: 10px;
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #e17a69;
}

section.cover > p:last-of-type {
  position: absolute;
  right: 72px;
  bottom: 30px;
  left: 72px;
  margin: 0;
  padding-top: 13px;
  border-top: 1px solid rgba(219, 231, 221, 0.13);
  color: #a4b0a8;
  font-size: 11px;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}
</style>

<!-- _class: cover -->

![Solicode Tanger](assets/solicode-logo.png)

**DEVELOPER PRESENTATION** / 2026

`DEVELOPMENT / PHP`

# PHP

# DEBUGGING

Analyze. Trace. Understand. Fix.

| Presented by | Encadrant |
|:--|:--|
| Mounir Maimouni | E-serraj Fouad |

```php
<?php
function trace($value) {
  return $value;
}

$result = trace($input); // breakpoint
```

Solicode Tanger &mdash; 2026

---

## **Plan**

1. Introduction and Technical Stack
2. Definitions
3. The Problem
4. Solution and Demonstration
5. Conclusion

---

## **1. Introduction and Technical Stack**
Debugging is an essential practice in software development. It allows developers to follow program execution, inspect variables, and identify the source of errors.

### **Technical Stack**

- **PHP 8.5:** The programming language used to execute the code.
- **Xdebug 3.5:** A PHP extension that enables debugging.
- **Visual Studio Code:** The IDE used to control and visualize the debugging process.
- **PHP Debug:** A VS Code extension that enables communication with Xdebug.

---

## **2. Definitions**

- **Debugging:** The process of analyzing program execution to identify, understand, and fix errors.
- **Breakpoint:** A point placed on a line of code where execution pauses, allowing the developer to inspect the program's state.
- **Step Over:** Executes the current line without entering the functions being called.
- **Step Into:** Enters a function to analyze its internal execution.
- **Step Out:** Finishes the execution of the current function and returns to its caller.
- **Variables:** Allow developers to inspect variable values during program execution.
- **Call Stack:** Displays the chain of function calls that led to the current execution point.

---

## **3. The Problem**
During development, it can sometimes be difficult to understand why a program does not produce the expected result.

A program may return an incorrect result without displaying any error message.

**How can we identify the responsible line and understand what is actually happening?**

---

## **4. Solution and Demonstration**

### **The Solution: Xdebug**
Xdebug is a PHP extension that allows developers to analyze code execution through interactive debugging.

### **Workflow**

1. Configure Xdebug and VS Code.
2. Start the debugging session.
3. Set a breakpoint.
4. Execute the program.
5. Inspect variables and the Call Stack.
6. Use Step Over, Step Into, and Step Out.

---

### **Practical Demonstration**

This walkthrough follows a PHP program as it runs, using Xdebug to inspect each step.

- Xdebug configuration.
- Setting a breakpoint.
- Executing the program.
- Inspecting variables.
- Navigating through code execution using debugging commands.

---

## **5. Conclusion**
Debugging allows us to better understand how our programs work, detect errors more efficiently, and improve code quality.

**Xdebug transforms debugging into an interactive analysis of program execution.**
