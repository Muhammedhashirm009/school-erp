# School ERP - Preschool Admin User Guide

Welcome to your School ERP! This system is installed directly on your PC and runs entirely offline—no internet connection required. 

Follow this guide to perform all daily administrative tasks for your preschool (LKG & UKG).

---

## 1. How to Open the Application
1. Double-click the **School ERP** shortcut on your desktop.
2. If there is no shortcut, open any web browser (Google Chrome, Microsoft Edge, etc.) and type this address:
   ```text
   http://localhost:8000
   ```
3. Log in using your email and password.
   - **Admin User**: Full access (can change fees, delete records, run payroll).
   - **Staff User**: Standard access (can record payments, mark attendance, view lists).

---

## 2. Managing Students
### Adding a New Student
1. Click **Students** in the left sidebar menu.
2. Click the **Add Student** button in the top-right corner.
3. Fill in the student's details (Admission No, Name, Date of Birth, Class LKG/UKG, Parent Name, and Parent Phone Number).
4. Click **Save Student**. The system will immediately create a "Joining Fee" invoice for them.

### Finding a Student and Viewing Their Ledger
- Use the **Search Bar** on the Students list to type the student's name or admission number.
- Click on the student's name to open their profile. This page shows their **Fee Ledger**—a historical log of all invoices generated, payments made, and current outstanding balances.

### Student Leaving the School ("Mark as Left")
- On the student's profile page, click **Mark as Left** if a student leaves mid-term.
- Enter the date they left and the reason.
- You will be shown a list of their future unpaid invoices. You can check or uncheck them to cancel them so you don't keep billing them.

---

## 3. Recording a Fee Payment
When a parent pays a fee, you must record it in the system:
1. Click **Fees** in the left sidebar.
2. Look for the student's name in the **Pending Dues** list.
3. Click the **Record Payment** button next to their unpaid or partially paid invoice.
4. In the pop-up window:
   - Enter the **Amount Paid** (supports partial payments if they pay in installments).
   - Select the **Payment Mode** (Cash, UPI, or Bank Transfer).
   - Add any remarks/notes if needed.
5. Click **Submit**. The system will automatically update the invoice status (e.g., changes to "Paid" if fully paid, or "Partially Paid" if a balance remains).

---

## 4. Marking Teacher Attendance
Marking daily teacher attendance is critical to automate payroll calculations:
1. Click **Teacher Attendance** in the left sidebar.
2. For the selected date, you will see a list of all active teachers.
3. Select the correct toggle for each teacher:
   - **Present**
   - **Absent**
   - **Half Day**
   - **Paid Leave**
   - **Unpaid Leave**
4. Click **Save Attendance** at the bottom.

---

## 5. Reviewing and Generating Payroll
At the end of each month, generate salaries for the staff:
1. Click **Payroll** in the left sidebar.
2. Select the **Month** and **Year**, then click **Generate Draft**.
3. The system will calculate salaries:
   - For **Monthly Salary** teachers, it will pro-rate their salary and deduct pay for any "Absent" or "Unpaid Leave" days logged during the month.
   - For **Daily Wage** teachers, it will calculate salary based on `daily_rate * present_days`.
4. Click **Review** on a draft payroll run to edit any custom deductions or salary adjustments.
5. Once verified, click **Finalize and Pay** to mark the payroll as finalized and record the payment.

---

## 6. Recording School Expenses
To keep track of preschool spending (rent, electricity, cleaning supplies, teaching aids):
1. Click **Expenses** in the left sidebar.
2. Click **Record Expense**.
3. Choose a category (Rent, Utilities, Supplies, Salaries, Maintenance, or Other).
4. Enter the amount, date, and description.
5. *Optional*: You can upload a photo or scan of the receipt for record-keeping.
6. Click **Save Expense**. The dashboard and reports will instantly update to show total monthly expenses.

---

## 7. Bulk Class Promotions (End of Academic Year)
At the end of the school year, you can promote students in bulk:
1. Click **Promote Students** in the left sidebar.
2. Choose **LKG to UKG** or **UKG to Graduated**:
   - For **LKG to UKG**, the system lists all active LKG students. Check the boxes next to the students who are moving up to UKG. Uncheck any students repeating LKG.
   - For **UKG to Graduated**, the system lists all active UKG students who will graduate and leave the active student body.
3. Verify the names and click **Confirm Promotion**.
4. The system will update their classes, save their status histories, and automatically cancel any future-dated unpaid invoices that were billed at LKG rates so they can be billed at UKG rates.

---

## 8. View and Export Reports
To see your financial reports:
1. Click **Reports** in the left sidebar.
2. Select a date range (e.g., this month, last quarter).
3. View the total fee collection breakdown and total school expenses.
4. Click **Print/Export PDF** to save or print a beautifully styled paper copy of the report.
