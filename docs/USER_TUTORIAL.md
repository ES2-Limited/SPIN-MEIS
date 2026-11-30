# SPIN MEIS 2.0 — User Tutorial

## 1. Overview & Navigation
SPIN MEIS 2.0 is organized into five main sections in the left sidebar:
- **Overview:**
  - **Dashboard (`/`):** Headline KPIs, category scorecard, portfolio health charts, and quick-action buttons.
  - **IIS Field Forms (`/iis-forms`):** Structured scheme-level forms (`IIS 02`, `04`, `09`, `10`, `13`) that auto-calculate indicators.
- **Indicator Categories (`/categories/{slug}`):**
  - *Results Framework (PAD)*, *Communication Framework*, *Behaviour Change Communication*, *Grievance Mechanism KPIs*, *Gender & Social Inclusion*, plus *Impact Indicators*.
- **Project Data:**
  - *River Basin* (`/project-data/river-basin`), *Procurement* (`/project-data/procurement`), and *AWP&B & Finance* (`/project-data/awpb`).
- **Reporting (`/reports`):** Quarterly and annual M&E reports.
- **Administration:** *Users & Roles* (`/admin/users`), *Categories* (`/admin/categories`), *Master Data* (`/admin/master-data`), *Audit Log* (`/admin/audit-log`).

---

## 2. Three Ways to Enter Data

### A. Quick Quarterly Entry (Popup Modal)
1. Open any category from the sidebar (e.g., **Results Framework (PAD)**).
2. Click **Enter** on any indicator row.
3. Select the **Year** (`2025–2029`), enter values for **Q1–Q4**, add optional **Notes / Evidence**, and click **Save Draft**.

### B. Structured IIS Field Forms (`/iis-forms`)
Use this when entering scheme-level field data so MEIS does the math for you:
1. Select your **Irrigation Scheme** (from the 23 Model 1 & Model 2 schemes) and **Reporting Year**.
2. Choose the form tab:
   - **IIS 02 (Form 10):** Enter WUA details and tick the 9 functionality criteria → auto-rolls up to `PDO-2`.
   - **IIS 04 (Table 22):** Enter `New (Ha)`, `Rehabilitated (Ha)`, and handover status → auto-rolls up to `PDO-3`.
   - **IIS 09 (Table 28):** Enter `Billed (NGN)` and `Collected (NGN)` → auto-calculates recovery `%` (`IR-2.1`).
   - **IIS 10 (Table 10.1):** Enter `Contribution (NGN)` and `FX Rate` → auto-converts to `USD` (`IR-2.2`).
   - **IIS 13 (Table 26):** Enter `1st Dry`, `2nd Dry`, `Wet`, and `Irrigated Area (Ha)` → auto-calculates Cropping Intensity `%` (`IR-2.5`).
3. Click **Save** — the raw form is archived in `register_entries` and a `Draft` `IndicatorValue` is created.

### C. Bulk CSV Upload (`/uploads`)
1. Go to **Bulk Upload** (`/uploads`).
2. Choose a `.csv` file (`indicator_code,owner_type,owner_code,year,quarter,numerator,denominator,value,comment`) and click **Validate & Preview**.
3. Review any row-level errors. Once there are `0` errors, click **Confirm & Commit Drafts**.

---

## 3. Approval Workflow & Ownership
Every value moves through four stages:
1. **Draft:** Editable by the data entry officer.
2. **Submitted:** Locked for the submitter; ready for verification.
3. **Verified:** Checked by the owner unit (**RBDA** for Model 1 schemes, **State SPIU** for Model 2 schemes). *Note: the same user cannot both submit and verify the same record.*
4. **Approved:** Approved by the **FPMU M&E Specialist**. Approved records are locked; changes require a reopening request with a reason.

---

## 4. Generating Reports (`/reports`)
1. Go to **Reports** (`/reports`).
2. Select **Year** and **Quarter**, then click **Generate Quarterly** or **Generate Annual**.
3. If any value in that period is not yet `Approved`, the report is flagged with **DRAFT WATERMARK**. Once all values are approved, regenerating produces an **Approved Clean** report.
