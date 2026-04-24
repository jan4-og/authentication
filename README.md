# Laboratory 2: Authentication
**Course:** ACT 2 WAD 1  
**Project Title:** Authentication System (Theatrical Theme Implementation)  
**Storage Method:** JSON File Persistence  

---

## 1. Technical Specifications
- **Backend Language:** PHP
- **Data Storage:** `users.json`
- **State Management:** Native PHP Sessions (`$_SESSION`)
- **Security Implementation:** One-way password hashing via `password_hash()` and `password_verify()`
- **Frontend Architecture:** HTML5 / CSS3

## 2. System Components
### 2.1 Registration Module (`register.php`)
Facilitates the collection of user identifiers. Appends new user objects into a JSON repository through server-side processing. Data integrity is maintained by ensuring that passwords are never stored in plain text.

### 2.2 Authentication Module (`login.php`)
Serves as the primary entry point. Retrieves the data from the local JSON store, compares the provided email, and validates the cryptographic hash of the password.

### 2.3 Dashboard and Session Protection (`index.php`)
Utilizes a conditional session check at the header level to ensure that only authenticated users can access the interface. Unauthorized access attempts are automatically redirected to the login module.

### 2.4 Session Termination (`logout.php`)
The logout module ensures a secure exit by executing `session_unset()` and `session_destroy()`. This process invalidates the session token on the server and clears the browser state before redirecting to the portal entrance.

## 3. Visual Documentation
*Refer to the submitted screenshots for the following interfaces:*

**Registration Interface**
![Registration Page](assets\img\Register.png)

**Authentication Interface**
![Login Page](assets\img\Login.png)

**Authenticated Dashboard**
![Dashboard](assets\img\Index_Dashboard.png)

**Logout Interface**
![Logout](assets\img\Logout.png)


---
**Submission Date:** April 25, 2026  
**Submitted By:** Nollora, Janelyn G.