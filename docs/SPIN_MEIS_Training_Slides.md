# SPIN MEIS 2.0 — Training Slide Deck

````carousel
# Slide 1: Welcome to SPIN MEIS 2.0
**Monitoring & Evaluation Information System**  
Federal Ministry of Water Resources and Sanitation (FMWR&S) · SPIN Project (P179684)

- **Single source of truth** for 115 indicator lines across 5 categories
- **23 participating schemes** (11 Model 1 RBDA-managed · 12 Model 2 State-managed)
- **Role-based access & approval:** `Draft → Submitted → Verified → Approved`
- **Works online & offline** (PWA + IndexedDB sync)

<!-- slide -->
# Slide 2: Navigating the Workspace
Use the **left sidebar** to jump to any module:
- **Overview:** `Dashboard` (scorecard & charts) · `IIS Field Forms` (structured forms)
- **Indicator Categories:** Results Framework (PAD), Communication, Behaviour Change, GRM KPIs, Gender & Social Inclusion, Impact
- **Project Data:** River Basin, Procurement (`Goods & NCS`, `Works`, `Consultancy`, `Reports`), AWP&B & Finance
- **Reporting:** Quarterly & Annual M&E Reports
- **Administration:** Users & Roles, Categories, Master Data, Audit Log

<!-- slide -->
# Slide 3: Method 1 — Quick Quarterly Entry
1. Open any category from the sidebar (e.g. **Results Framework (PAD)**).
2. Click **Enter** on any indicator row.
3. In the popup modal:
   - Select **Year** (`2025–2029`)
   - Enter values for **Q1, Q2, Q3, Q4**
   - Add **Means of verification / notes**
4. Click **Save Draft**.

<!-- slide -->
# Slide 4: Method 2 — Structured IIS Field Forms (`/iis-forms`)
Let MEIS do the calculations for you:
- **IIS 02 (Form 10):** WUA 9-criteria assessment → auto-calculates `PDO-2`
- **IIS 04 (Table 22):** `New (Ha)` + `Rehabilitated (Ha)` + handover → `PDO-3`
- **IIS 09 (Table 28):** `Billed (NGN)` vs `Collected (NGN)` → `IR-2.1` (%)
- **IIS 10 (Table 10.1):** `NGN` + `CBN FX Rate` → `IR-2.2` (USD)
- **IIS 13 (Table 26):** `1st Dry` + `2nd Dry` + `Wet` / `Irrigated (Ha)` → `IR-2.5` (%)

<!-- slide -->
# Slide 5: Method 3 — Bulk CSV Upload (`/uploads`)
1. Go to **Bulk Upload** (`/uploads`).
2. Select your `.csv` file (`indicator_code,owner_type,owner_code,year,quarter,numerator,denominator,value,comment`).
3. Click **Validate & Preview** — any bad rows or cross-state rows are flagged.
4. Once `0` errors remain, click **Confirm & Commit Drafts**.

<!-- slide -->
# Slide 6: Approval Workflow & Reports
- **Draft → Submitted → Verified → Approved**
  - **Model 1 schemes:** Verified by **RBDA**
  - **Model 2 schemes:** Verified by **State SPIU**
  - **Final Approval:** **FPMU M&E Specialist** (locks record)
- **Reports (`/reports`):**
  - Select Year & Quarter → click **Generate Quarterly** or **Generate Annual**.
  - Reports with unapproved values carry a **DRAFT WATERMARK** until all values are approved.
````
