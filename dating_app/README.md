# LoveLink - Vulnerable Dating Web Application 

# Project Overview

LoveLink is a deliberately vulnerable dating web application built for a Secure Web Development course. This application demonstrates common web security vulnerabilities in a realistic dating app context.

# Academic Purpose (Secure Web Development CA II 60% )
- Phase 1: Build with intentional security vulnerabilities
- Phase 2: Systematically fix all security issues (upcoming..)

Phase 1 implementation below:
# Intentional Security Vulnerabilities

| Vulnerability | Location | Risk Level |
|---------------|----------|------------|
| SQL Injection | Login form |  CRITICAL |
| Cross-Site Scripting (XSS) | Profile bio/fields |  CRITICAL |
| Broken Access Control | Admin panel access |  CRITICAL |
| Insecure Direct Object Reference | User data exposure |  CRITICAL |
| Plain Text Passwords | User registration |  CRITICAL |
| No Input Validation | All forms |  HIGH |
| No CSRF Protection | All state-changing operations |  HIGH |
| Weak Session Management | Session handling |  HIGH |

# Technology Stack

- Backend: PHP
- Frontend: HTML5, CSS3, JavaScript
- Database: MySQL (via XAMPP)
- Server: Apache (XAMPP)
- Security: Intentionally vulnerable code

# Installation & Setup

Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)
- Web browser
- Git (optional)

# Quick Setup (5 minutes)

1. Install XAMPP
   bash
   # Download from https://www.apachefriends.org/
   # Install with default settings