# Practical Tasks – Software Support Engineer Assessment

## Practical Task 1 – Invoice Total Mismatch Investigation

### Client Ticket

> Invoice INV-1042 shows LKR 45,000, but my items only add up to LKR 43,500. Please fix it urgently.

### Given Data

**Invoices**

| id | invoice_no | customer | total | status |
|---:|---|---|---:|---|
| 1041 | INV-1041 | Saman Stores | 12,000 | paid |
| 1042 | INV-1042 | Lakmal Caterers | 45,000 | unpaid |
| 1043 | INV-1043 | Nimal Bakers | 8,000 | paid |

**Invoice_items**

| id | invoice_id | item | qty | unit_price | deleted_at |
|---:|---:|---|---:|---:|---|
| 1 | 1041 | Flour 1kg | 40 | 300 | NULL |
| 2 | 1042 | Rice packet | 10 | 2,500 | NULL |
| 3 | 1042 | Chicken curry | 5 | 3,000 | NULL |
| 4 | 1042 | Juice jug | 1 | 3,500 | NULL |
| 5 | 1042 | Dessert tray | 1 | 1,500 | 2026-11-30 16:20 |
| 6 | 1043 | Bread loaf | 40 | 200 | NULL |

### 1. SQL Query – Find Invoices with Mismatched Totals

```sql
SELECT
    i.id,
    i.invoice_no,
    i.customer,
    i.total AS invoice_total,
    COALESCE(SUM(ii.qty * ii.unit_price), 0) AS calculated_total,
    i.total - COALESCE(SUM(ii.qty * ii.unit_price), 0) AS difference
FROM invoices i
LEFT JOIN invoice_items ii
    ON i.id = ii.invoice_id
    AND ii.deleted_at IS NULL
GROUP BY
    i.id,
    i.invoice_no,
    i.customer,
    i.total
HAVING i.total <> COALESCE(SUM(ii.qty * ii.unit_price), 0);
```

**Explanation:**

- `LEFT JOIN` includes invoices even if they have no associated items.
- `deleted_at IS NULL` excludes soft-deleted items.
- `SUM(qty * unit_price)` calculates the total of active items.
- `COALESCE` handles invoices with no active items.
- `HAVING` filters invoices where the stored total does not match the calculated total.

**Expected Result:**

| Invoice | Stored Total (LKR) | Calculated Total (LKR) | Difference (LKR) |
|---|---:|---:|---:|
| INV-1042 | 45,000 | 43,500 | 1,500 |

INV-1041 and INV-1043 should not appear because their invoice totals match their active item totals.

### 2. Root Cause Analysis – INV-1042

The affected invoice belongs to **Lakmal Caterers**.

| Item | Calculation | Amount (LKR) |
|---|---:|---:|
| Rice packet | 10 × 2,500 | 25,000 |
| Chicken curry | 5 × 3,000 | 15,000 |
| Juice jug | 1 × 3,500 | 3,500 |
| Dessert tray | Soft-deleted | Excluded |
| **Active items total** | | **43,500** |

**Investigation findings:**

- Stored invoice total: LKR 45,000.
- Active items total: LKR 43,500.
- Difference: LKR 1,500.
- Dessert tray worth LKR 1,500 was soft-deleted on 2026-11-30 at 16:20.

**Root cause:** The dessert tray was soft-deleted, but the invoice total was not recalculated. The stored total still includes the deleted item's value.

The expected invoice total is LKR 43,500, assuming there are no additional taxes, discounts or charges.

### 3. Client Reply

Hi,

Thank you for reporting this issue. We identified that a deleted item worth LKR 1,500 was still included in the invoice total. The correct total based on the active items is LKR 43,500.

We are escalating this for correction and will update you once it is resolved.

Sorry for the inconvenience.

### 4. Developer Escalation Note

**Subject: Urgent – Invoice Total Mismatch (INV-1042)**

**Issue:** Invoice INV-1042 for Lakmal Caterers displays LKR 45,000, but its active items total LKR 43,500.

**Investigation findings:**
- Invoice total in the database: LKR 45,000.
- Active items total: LKR 43,500.
- Dessert tray worth LKR 1,500 was soft-deleted on 2026-11-30 at 16:20.
- The invoice total was not recalculated after the item was deleted.

**Expected behaviour:** The invoice total should reflect only active invoice items.

**Requested actions:**
1. Verify and correct INV-1042 to LKR 43,500, subject to confirming there are no additional charges.
2. Investigate why soft-deleting an invoice item does not trigger invoice total recalculation.
3. Ensure future item additions, updates and deletions correctly recalculate invoice totals.
4. Check other invoices for similar discrepancies.

**Priority:** High – Financial data accuracy issue.

---

**Support Engineer Note:** Do not directly modify financial records without authorization. Document the discrepancy, escalate it to the development team and follow the approved correction process.