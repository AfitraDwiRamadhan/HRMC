# 🚀 PHASE 3: INTERNAL DASHBOARD - COMPREHENSIVE PLAN

## 📋 Phase 3 Overview

**Objective**: Build fully functional internal dashboards for each role with specific features

**Duration**: 3-4 sessions (estimated)  
**Status**: 🟢 STARTING

---

## 🎯 Phase 3 Objectives by Role

### 1️⃣ MEDICAL STAFF DASHBOARD (`/dashboard/medis/*`)

#### 1.1 Jadwal (Schedule Management)
- [ ] Display personal duty schedule
- [ ] Show duty calendar by month/week
- [ ] Filter by date range
- [ ] Display duty status (On-Duty, Off-Duty, On-Call)
- [ ] Export schedule to PDF
- [ ] View colleague schedules (read-only)

#### 1.2 Handbook (Knowledge Base)
- [ ] Browse medical SOP documents
- [ ] Search handbook articles
- [ ] Categorize by department/specialization
- [ ] Mark articles as read/favorite
- [ ] View recently updated articles
- [ ] Download PDFs

#### 1.3 Ujian (Examination System)
- [ ] View available exams
- [ ] Take exam (multiple choice)
- [ ] Submit exam and get score
- [ ] View exam history & results
- [ ] See passing score requirement
- [ ] Get certificate after passing

#### 1.4 Rank System
- [ ] View current rank/pangkat
- [ ] See rank progression roadmap
- [ ] View requirements for next rank
- [ ] Display achievements/badges
- [ ] Show rank history timeline

---

### 2️⃣ PHARMACY STAFF DASHBOARD (`/dashboard/apoteker/*`)

#### 2.1 Inventory Management
- [ ] View total stock summary
- [ ] See stock levels by medicine
- [ ] Alert for low stock items
- [ ] Add new medicine to inventory
- [ ] Update stock quantity
- [ ] Search/filter medicines

#### 2.2 Orders (Medicine Orders)
- [ ] View all pending orders
- [ ] View completed orders
- [ ] Update order status (pending → processing → done)
- [ ] See order details (patient, medicine, quantity)
- [ ] Print order receipt
- [ ] Filter orders by date/status

#### 2.3 Transactions
- [ ] Record medicine sale transactions
- [ ] View transaction history
- [ ] See sales by date/medicine/patient
- [ ] Calculate total sales
- [ ] Export transaction report

#### 2.4 Reports & Analytics
- [ ] Sales report (daily/weekly/monthly)
- [ ] Top selling medicines
- [ ] Stock movement report
- [ ] Low stock alert list
- [ ] Revenue summary
- [ ] Export reports to Excel/PDF

---

### 3️⃣ MANAGEMENT DASHBOARD (`/dashboard/petinggi/*`)

#### 3.1 Staff Management
- [ ] View all staff (medical, pharmacy, etc)
- [ ] Add new staff member
- [ ] Edit staff details (name, role, rank, etc)
- [ ] Delete staff member
- [ ] Search/filter staff
- [ ] View staff activity logs
- [ ] Assign staff to department

#### 3.2 CMS (Content Management)
- [ ] Manage public website content
- [ ] Edit hero section text/images
- [ ] Manage medicine catalog
- [ ] Manage team/staff directory
- [ ] Edit footer content
- [ ] Manage system announcements

#### 3.3 Schedule Management
- [ ] View all staff schedules
- [ ] Create new duty schedule
- [ ] Assign staff to duties
- [ ] Resolve schedule conflicts
- [ ] Publish schedule
- [ ] View schedule statistics

#### 3.4 Reports & Statistics
- [ ] Dashboard analytics (staff, appointments, medicines)
- [ ] Monthly statistics
- [ ] Staff performance metrics
- [ ] System activity log
- [ ] Generate reports

#### 3.5 System Settings
- [ ] Manage system configuration
- [ ] View/manage system logs
- [ ] Backup database
- [ ] System health status

---

## 📊 Data Models Needed (Check existing migrations)

### Existing Tables ✅
- users (id, username, password, role, pangkat)
- medicines (id, nama, category, stock, harga, is_active)
- appointments (id, name, phone, email, keluhan, tanggal_janji, status)
- medicine_orders (id, medicine_id, quantity, total_harga, status)
- guest_messages (id, name, email, message, status)
- schedules (id, user_id, hari, jam_mulai, jam_selesai)

### New Tables Needed
- [ ] handbooks (id, title, content, category, created_by)
- [ ] exams (id, title, description, passing_score, created_by)
- [ ] exam_questions (id, exam_id, question, option_a, option_b, option_c, option_d, correct_answer)
- [ ] exam_submissions (id, exam_id, user_id, score, submitted_at)
- [ ] ranks (id, name, level, requirements)
- [ ] transactions (id, medicine_id, quantity, price, type, created_by)
- [ ] activity_logs (id, user_id, action, description, timestamp)

---

## 🗂️ File Structure to Create

```
Phase 3 Files:

Controllers (6 new):
├─ app/Http/Controllers/DashboardController.php (shared dashboard logic)
├─ app/Http/Controllers/JadwalController.php
├─ app/Http/Controllers/HandbookController.php
├─ app/Http/Controllers/UjianController.php
├─ app/Http/Controllers/InventoryController.php
└─ app/Http/Controllers/StaffController.php

Models (3 new):
├─ app/Models/Handbook.php
├─ app/Models/Exam.php
├─ app/Models/ExamSubmission.php
├─ app/Models/Transaction.php
└─ app/Models/Rank.php

Migrations (4 new):
├─ database/migrations/..._create_handbooks_table.php
├─ database/migrations/..._create_exams_table.php
├─ database/migrations/..._create_exam_submissions_table.php
├─ database/migrations/..._create_transactions_table.php
└─ database/migrations/..._create_ranks_table.php

Views (20+ new):
├─ resources/views/medis/jadwal.blade.php (filled)
├─ resources/views/medis/handbook.blade.php (filled)
├─ resources/views/medis/ujian.blade.php (filled)
├─ resources/views/medis/jadwal-create.blade.php (new)
├─ resources/views/apoteker/inventory-*.blade.php
├─ resources/views/apoteker/orders-*.blade.php
├─ resources/views/petinggi/staff-*.blade.php
├─ resources/views/petinggi/cms-*.blade.php
└─ resources/views/petinggi/schedules-*.blade.php

Routes (30+ new):
└─ routes/web.php (add Phase 3 routes)
```

---

## 📅 Implementation Plan (Priority Order)

### Session 1: Medical Staff - Jadwal & Handbook
- [ ] Create schedules migration (if needed)
- [ ] Create Jadwal controller
- [ ] Create jadwal views (list, create, edit)
- [ ] Add route handlers
- [ ] Create Handbook model & migration
- [ ] Create HandbookController
- [ ] Create handbook views
- [ ] Test both features

### Session 2: Medical Staff - Ujian & Pharmacy Inventory
- [ ] Create Exam & ExamSubmission models
- [ ] Create exam migration & questions migration
- [ ] Create UjianController
- [ ] Create exam views
- [ ] Create Inventory controller
- [ ] Create inventory views
- [ ] Test features

### Session 3: Pharmacy Orders & Management Staff CRUD
- [ ] Enhance ApotekerController for orders
- [ ] Create orders views
- [ ] Create StaffController for management
- [ ] Create staff CRUD views
- [ ] Add permission checks
- [ ] Test CRUD operations

### Session 4: Reports, Analytics & Polish
- [ ] Create report generation
- [ ] Add analytics/statistics
- [ ] Create CMS views
- [ ] Polish UI/styling
- [ ] Final testing
- [ ] Phase 3 completion

---

## 🔄 Workflow for Each Feature

For each dashboard feature:

1. **Analyze Requirements** - What data? What actions?
2. **Create/Update Migration** - Add tables if needed
3. **Create Model** - Define relationships
4. **Create Controller** - Logic & validation
5. **Create Views** - UI with Tailwind
6. **Add Routes** - Connect endpoints
7. **Test & Verify** - Ensure it works
8. **Polish** - Styling & UX improvements

---

## 🎨 UI/Styling Standards (from Phase 2)

- ✅ Tailwind CSS
- ✅ Responsive grid layouts
- ✅ Medical color scheme (reds/whites)
- ✅ Consistent navbar/footer
- ✅ Card-based design
- ✅ Hover effects
- ✅ Form styling
- ✅ Status badges

---

## 📊 Success Metrics for Phase 3

- [ ] All medical staff features working
- [ ] All pharmacy features working
- [ ] All management features working
- [ ] All CRUD operations tested
- [ ] No security vulnerabilities
- [ ] 90%+ test pass rate
- [ ] Professional UI/UX
- [ ] Documentation complete

---

## 🚀 Starting Point

**Current State**:
- Phase 2: AUTH & ROLES ✅ COMPLETE
- All controllers have basic structure
- All views have basic structure
- All routes defined
- Need to fill in the functionality

**First Step**: Start with Medical Staff dashboard - fill jadwal & handbook features

---

## 💡 Important Notes

1. **Use Existing Data**: Phase 1 already has medicines, appointments, schedules
2. **Role Protection**: All routes protected by middleware from Phase 2
3. **Testing**: Create comprehensive tests for each feature
4. **Scalability**: Keep code modular for future expansions
5. **Documentation**: Update README as we go

---

**Ready to start Phase 3?** 🚀

Next action: Start with Medical Staff - Jadwal feature implementation
