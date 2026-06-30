# Task 4: Security Enhancements - ApexPlanet

## Objective
Secure the full-stack blogging web application against common vulnerabilities like SQL Injection and unauthorized horizontal privilege escalation using modern defensive coding practices.

## Security Milestones Achieved
1. **Prepared Statements (SQLi Protection):** Replaced all dynamic query concatenations with structured PDO prepared statements (`$pdo->prepare()`) and token arrays to completely neutralize input exploitation.
2. **Server-Side Validation:** Enforced explicit input validation matrices, including a 6-character minimum threshold for passwords and required field verification.
3. **Role-Based Access Control (RBAC):** Extended the database relational architecture to process granular user role states (`admin` vs. `editor`) to securely isolate administrative functionalities.
