# Hands-On Practical – Software Support Engineer Assessment

## 1. Ticket Prioritization

| Priority | Ticket | Reason |
|---|---|---|
| P1 – Critical | A: POS cannot save bills | Directly affects restaurant operations and revenue during busy hours. |
| P1 – Critical | D: Incorrect EPF for all employees | Affects everyone and payroll is due tomorrow. |
| P2 – High | F: Attendance device offline | Attendance records are unavailable for one branch. |
| P3 – Medium | C: User forgot password | Affects one user; password reset can resolve it. |
| P4 – Low | B: Login page spelling mistake | Cosmetic issue with no major functional impact. |
| P4 – Low | E: New report format | Feature request, not an existing system failure. |

I would handle the POS issue first, while informing the payroll team about the EPF issue immediately. Priorities may change depending on business impact and SLA.

## 2. Production Log Investigation

**What failed?**

The application could not connect to the database while retrieving orders and inserting order items for branch 3.

**When?**
- 19:42:11 – SELECT query failed.
- 19:42:15 – INSERT query failed.
- 19:47:02 – Order #55821 was successfully saved.

**Likely cause:**

`SQLSTATE[HY000] [2002] Connection refused` usually means the database server was unavailable or not accepting connections.

I would check the database service, connection settings, network and database logs. The successful entry suggests connectivity may have recovered.

## 3. Browser Network Investigation

1. Open Chrome DevTools using `F12`.
2. Select the Network tab.
3. Refresh the affected page.
4. Look for failed requests highlighted in red.
5. Check the request URL, method, status code and response.

Common errors:
- 401 – Authentication failed.
- 403 – Permission denied.
- 404 – Endpoint not found.
- 419 – Session or CSRF issue.
- 422 – Validation error.
- 500 – Server error.

The actual failed request needs to be checked in the browser; it cannot be identified from the question alone.

## 4. API Testing Using Postman

steps followed
1. Enter the provided API URL.
2. Select the correct HTTP method.
3. Add the token under Authorization → Bearer Token.
4. Add the required headers and request body.
5. Click Send and inspect the response.

Common causes:
- 401 – Invalid or expired token.
- 403 – Insufficient permissions.
- 404 – Incorrect endpoint.
- 422 – Invalid request data.
- 500 – Server side error.

I would verify the token, endpoint, method and payload before escalating. The exact cause requires the API details and response.

## 5. SQL – Employees Without Attendance Yesterday

Assuming MySQL and an `attendance_date` column:

```sql
SELECT e.id, e.name
FROM employees e
LEFT JOIN attendance a
    ON e.id = a.employee_id
    AND a.attendance_date >= CURRENT_DATE - INTERVAL 1 DAY
    AND a.attendance_date < CURRENT_DATE
WHERE a.employee_id IS NULL;
```

This returns employees without an attendance record yesterday.

## 6. SQL – Users Inactive for 30 Days

Assuming the users table has a `last_login_at` column:

```sql
SELECT id, name, email, last_login_at
FROM users
WHERE last_login_at IS NULL
   OR last_login_at < NOW() - INTERVAL 30 DAY;
```

This includes users who have never logged in and users whose last login was more than 30 days ago.

## 7. Correcting a Wrong Invoice Total in Production

I would first verify the invoice items, confirm the correct amount with finance, take a backup and obtain authorization.

For INV-1042, the expected total is LKR 43,500, assuming there are no additional charges.

```sql
START TRANSACTION;

SELECT id, total
FROM invoices
WHERE id = 1042
FOR UPDATE;

UPDATE invoices
SET total = (
    SELECT COALESCE(SUM(qty * unit_price), 0)
    FROM invoice_items
    WHERE invoice_id = 1042
      AND deleted_at IS NULL
)
WHERE id = 1042;

SELECT id, invoice_no, total
FROM invoices
WHERE id = 1042;

COMMIT;
```

If verification fails, use `ROLLBACK` instead of `COMMIT`.

I would never make a production financial correction without authorization and proper verification.

## 8. Kitchen Printer Troubleshooting

Printer IP: `192.168.1.50`

Commands I would use:

**Check network configuration (Windows):**

```cmd
ipconfig /all
```

**Check printer connectivity:**

```cmd
ping 192.168.1.50
```

**Check network route:**

```cmd
tracert 192.168.1.50
```

**Check printing port (PowerShell):**

```powershell
Test-NetConnection 192.168.1.50 -Port 9100
```

**Check printer queue:**

```cmd
control printers
```

I would also check power, paper, cables, printer IP and print queue. If necessary, restart the printer and test again.

## 9. Bank Deposit vs System Receipt Mismatches

I would compare both exports using transaction references and amounts.

Assuming the data is imported into two tables:

```sql
SELECT
    b.reference_no,
    b.amount AS bank_amount,
    s.amount AS system_amount
FROM bank_deposits b
LEFT JOIN system_receipts s
    ON b.reference_no = s.reference_no
WHERE s.reference_no IS NULL
   OR b.amount <> s.amount;
```

I would also check for receipts missing from the bank export, duplicate references and date differences.

The actual mismatches require the two export files.

## 10. Jira Ticket – Invoice Mismatch

**Title:** Invoice INV-1042 displays incorrect total.

**Priority:** High

**Description:**

Invoice INV-1042 for Lakmal Caterers displays LKR 45,000, but its active items total LKR 43,500.

**Findings:**
- Dessert tray worth LKR 1,500 was soft-deleted.
- Invoice total was not recalculated.
- The stored total still includes the deleted item.

**Expected:** Invoice total should be LKR 43,500, subject to checking additional charges.

**Requested fix:**
1. Correct the affected invoice with authorization.
2. Fix the invoice recalculation logic.
3. Exclude soft-deleted items.
4. Check other invoices for similar issues.

## 11. Help Article – How to Fix: Kitchen Printer Not Printing

### Step 1: Check the printer
- Confirm power is on.
- Check paper and printer error lights.
- Check the Ethernet cable.

### Step 2: Check connectivity

```cmd
ping 192.168.1.50
```

If there is no response, check the IP address, cable and network switch.

### Step 3: Check the printing port

```powershell
Test-NetConnection 192.168.1.50 -Port 9100
```

### Step 4: Check the print queue
- Open Devices and Printers.
- Check whether the printer is offline or paused.
- Clear stuck jobs if appropriate.

### Step 5: Restart and test
- Restart the printer.
- Confirm the correct printer is selected in the POS.
- Print a test order.

### Step 6: Escalate if unresolved

Record the printer model, IP address, error message and troubleshooting results before escalating to the technical team.

**Note:** Inform restaurant staff and arrange an alternative way to receive orders while troubleshooting.

---

**Final note:** Browser errors, API failures and bank mismatches require