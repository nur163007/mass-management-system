# Mass Management System (MMS) — User Manual

> **কোনো code পরিবর্তন হয়নি; এটা বিদ্যমান সিস্টেমের ব্যবহার-নির্দেশিকা।**
> URL: `http://mass-management-system.test`

---

## 1. রোল (Roles)

| রোল | `role_id` | মানে |
|---|---|---|
| **Super Admin** | 1 | সম্পূর্ণ অ্যাক্সেস; member role/password, menu/role, **সব approve** ইত্যাদি। |
| **Manager** | 2 | **Manager** — operations, meals, expenses; নিচের সবকিছু + admin-style অংশ (কিন্তু role/menu admin ও member password reset নয়)। |
| **Member / User** | 3 | সাধারণ mess সদস্য; নিজের meal/expanse/payment/food-advance/profile। |

> এই manual মূলত **Member (role 3)** ও **Manager (role 2)**-কে লক্ষ্য করে।

---

## 2. Login / Registration / Profile

### Login — `http://mass-management-system.test/`
- **Email** + **Password**; **Show/Hide password** (eye toggle)।
- **Remember Me** checkbox (`name="remember"`, value `1`): check করলে **persistent remember-cookie + `members.remember_token`**; session শেষ হলেও/আবার login page hit করলে **সেই account/session restore**; **last intended page-এ ফেরায়**। **Log out** করলে remember token + cookie মুছে যায়।
- **Register a new membership** → `user_registration`।

### Registration — `http://mass-management-system.test/user_registration`
- `Full Name`, `Phone No`, `Email`, `Password`, `Permanent Address`, optional `Photo`, optional `NID Photo`; `POST` `register.user`; `@csrf`।

### My Profile — menu **My Profile** (`profile.view`) — `profile/view-profile`
**সবার জন্য:**
- **Photo**: `Change Photo` + `Update Photo` (`admin.photo.change` / `user.photo.change`); `@csrf`।
- **Profile Update**: `Name`, `Email`, `Phone`, `Address` (`admin.update.profile` / `user.update.profile`)।
- **Password Update**: `Current Password`, `New Password`, `Confirm Password` (`admin.change.password` / `user.change.password`)।
- member-info card + role badge + email/phone/address।

---

## 3. Sidebar menus

মেনু **`MenuService` + `menus`/`menu_roles` table** থেকে আসে; রোল অনুযায়ী দেখায়। নিচে দুই রোলের menu।

---

# PART A — MEMBER (User, role 3)

## A.1 Dashboard
- **menu `Dashboard`** (`dashboard`): নিজের member dashboard।

## A.2 Manage Meal — menu `Manage Meal`
> রোলে role-3 flow `UserMealController`।

### `Add Meal` (`admin.add.meal` → user)
- `meal/addMeal`. **Meal Date** (`Y-m-d`), **Breakfast**, **Lunch**, **Dinner**।
- **counts**: কমপক্ষে একটি পূরণ; **0.1-ধাপ fraction**, max **10.5**; **যে amount দিবেন হুবহু store**; `success` → list।
- **duplicate date** → error; **`month` auto** (`date('F')`); **`status=0 pending`**।

### `View Meal` (`admin.view.meal` → `user.viewMeal` → `meal/viewMeal`)
- **Month filter** + `All Months`; **current month selected + shown by default**; বদলানো যায়।
- **Approved / Pending** cards আলাদা; **Monthly Meal Summary** (month grouped); totals (`breakfast+lunch+dinner`)।
- **no status/edit on list**; **view** → `meal/detailsMeal/{member}/{month}` **daily breakdown**।
- `meal/mealDetails/{id}`: member-wise meal list + totals।

### Edit pending meal — `user/meal/editMeal/{id}` (`user.editMeal`)
- **approved না হওয়া পর্যন্ত** edit করা যায়; `status=0` + own + member check।
- **Date** (`Y-m-d`, current দেখায়, selected থাকে); `breakfast/lunch/dinner` (fraction 0.1); `month` recalc; duplicate check; `success` → list/details।
- **approved meal** edit নয় (`not_allowed`)।
- pending-meal page `user/pendingMeal`, meal **delete** admin-side।

## A.3 Manage Food Expanse — menu `Manage Food Expanse`
### `Add Expanse` (`expanse/addExpanse`)
- `@csrf`; `cost_bearer` `food_advance`/`user`; `date`; `category_id` optional।
- **Item(s)**: `item_name_id`, `weight`, `unit`, `amount` (0.5/1-digit... amount numeric), **Add More** + remove; `auto quick-create` item; `invoice_no`; `total_amount`; **`status=0 pending`**; `month` auto।
- user `expanse/addExpanse`→`user.add.expanse`; `user.expanse` store `user/expanse/store`... `store.user.expanse`।

### `View Expanse` (`expanse/viewExpanse`)
- one page; **Approved + Pending cards**; **month shown grouped + month filter**; current month...; `total`; **no status/edit on list**; **view**→`expanse/detailsExpanse/{invoice}` / `expanse/detailsExpanse/{invoice}/{id}`।
- details: member info, item details; **approved না হওয়া পর্যন্ত line-item-wise Edit**; **edit until approved**; **approved pending** status।

### Edit pending expanse
- `user/expanse/editExpanse/{id}` (`user.edit.expanse`): line-item edit; `user.update.expanse`; `@csrf`; `exDetailID`; `item_name_id[]/weight[]/unit[]/amount[]`, `cost_bearer`, `date`; **Add More**; **approved না হওয়া পর্যন্ত**; `total_amount` recalc।
- (admin `expanse/editExpanseAlias/{id}`, `expanse/editInvoice/{invoice}` separate; member uses `user.*`.)

## A.4 Manage Payments — menu `Manage Payments`
### `Add Payment` (`payment/addPayment` → user)
- `@csrf`; member (own for user); `payment_amount`, `payment_type`, `date`, `month`, `notes`; `POST`. payment_type যেমন `food_advance`, `room_rent`, `room_advance`, `water`, `internet`, `electricity`, `gas`, `bua_moyla`, `meal_expanse_payment`, `meal_payment`।
### `View Payment` (`payment/viewPayment` → `payment.myPayment`-ish own)
- নিজের payment list; filter; details।
### `My Payment` (`payment.myPayment`)
- **নিজের পেমেন্ট/statement**, month; totals; download PDF (`payment.myPayment.pdf`)।

## A.5 Food Advance (menu `Food Advance` under `Manage Payments`)
### `foodAdvance` / `user/foodAdvance`
- **Add Food Advance** (`user.foodAdvance.create`): `amount`, `date`, `notes`; **`status=0 pending`**; member own।
- **View**: `Advance Paid`, `month`, `status`, `refunded`; `receipt`; **approved না হওয়া পর্যন্ত edit** (`user.foodAdvance.edit` → `status=0`); `view`→details।
- **refund** info shown (`refunded`, `refunded_amount`, `refunded_date`); refund approve admin/manager side।

## A.6 Bills Management — menu `Bills Management`
- `View Bills` (`bill`); নিজের bill; `My Bill`; `Cost Paid By`; member-specific responsibility (`has_bill_responsibility` menu for assigned); `Pay`/`payment`...; `member has bill_responsibility` → extra menu।
- **member শুধু View Bills** (Add Bill / Bill Responsibilities admin/manager)।

## A.7 Meal rate Calculate / Reports — menu `Meal rate Calculate` (`admin.total.report`, `totalReports`)
- `@if role`...; `ReportController@report`; **current month selected + current-month range**; `from_date`/`to_date`; `month`; generate; `viewReports`; meal_rate `total_amount/total_meal`, approved meals, exclude superadmin; `member_meal`; `Download PDF/Excel` role-limited (Excel admin/manager)।
- dashboard **Meal Rate card**→`totalReports`, **`meal_rate` accurate** (`total_bazar/total_meal`, no integer rounding, exclude superadmin)।

---

# PART B — MANAGER (role 2)

Manager-এর **সব A.1–A.7** + admin-style নিচের সব।

## B.1 Manage Members — menu `Manage Members`
- `View Member` (`member/viewmembers`): list; view/edit; role display; photo; `memberStatus`; **Edit** (role 1+2); **NOT** add-member (super admin)।
- **NOT** `Add Member`, `admin.delete`, `Update Password`, `changeRole` (Super Admin only)।
- `has_bill_responsibility`, etc.।

## B.2 Room Management — menu `Room Management`
- `View Rooms` (`room`); `Assign Member` (`room/assign`: member + room + `advance_amount` + `payment_date`; `room_advance`...); `room/{id}` details; `room->roomAdvances`; `room_member`।
- `monthly_rent` sync; `@if role`.
- **Room advance (`room_advances`)**:
  - **Advance Paid**; `amount`, `payment_date`, `notes`।
  - **Update/Edit advance**: `room/advance/{id}/update` — `amount`, `payment_date`, `notes`; `room_advances.amount` + `room_member.advance_paid`=amount; **refund reset `refunded=0, refunded_amount=0, refunded_date=null`**; **re-store exact amount**; `@csrf`।
  - **Refund**: `room/advance/{id}/refund`; `refund_amount`, `refund_date`; `refunded=1`, `refunded_amount`, `refunded_date`; `room_member.advance_paid`; already-refunded block; **icon-only + text-nowrap buttons**।
  - **Remove member** (`room/remove/{memberId}`): `refund_amount`, `refund_date`; room clear; `refunded`; remove।
- capacity check; advance_amount; monthly rent; `room_advance`।

## B.3 Food Item — menu `Food Item`
- `Add Food Item`, `View Food Item`; `item_name`, `item_description`, `unit`, `food_category`, `photo`, `item_photo`; `food category` (add/edit); `store.foodItem`; edit/delete।

## B.4 Manage Food Expanse (admin view + edit + approve)
- `Add Expanse`, `View Expanse`; **`expanse/addExpanse` admin member-select `role 2/3`**; `@if`...
- **expanse approve `expanseStatus`** pending→approved; `cost_bearer=user`→**auto `Payment` `food_advance`**; **`payment` create**; approved...; **`total_amount`**; `category`; `members role !=1` totals।
- **`expanse/viewExpanse` admin monthly meal+expanse table**; **line-item edit**; **edit until approved**; `expanse/editExpanseAlias/{id}` + `update.expanse` **Add More**; `expanse/editInvoice/{invoice}` + `update.invoice`; `editInvoice`/`updateInvoice` role 1/2; **editExpanseAlias `update.expanse`**।
- `detailsExpanse` (`expanse/detailsExpanse/{invoice}` admin / `{invoice}/{id}` user)। `PDF/Excel`।

## B.5 Manage Meal (admin + approve)
- `Add Meal` admin member-select (`role 2/3`); `store.meal`; `admin.add.meal`; **admin breakfast semantic**; `total_meal_count`=`breakfast*0.5+lunch+dinner+curry*0.75`; `status=1` admin; **fraction**; `@if role`.
- `View Meal` `meal/viewMeal` admin table `total_meal_count` fallback; **month current-month default**; `meal/mealDetails/{member}`; **`member` exclude superadmin**; `monthly totals`.
- **APPROVE (Manager + Super Admin) `mealStatus`**: `meal/mealStatus/{id}/{status}`; **`@if status==0` line-item-wise approve on `meal/mealDetails/{id}`**; `@if role in [1,2]`; **once approved button gone**; toggle; `Payment`...; **`role !=3`**; **`role` check 403**।
- **edit meal `meal/editMeal/{id}` role 1/2**; `admin.update.meal` role 1/2; `admin.editMeal`; recalc `total_meal_count`; `@if role==1/2`; **`role`**; delete; `mealStatus`.
- `meal/mealStatus`. `meal/detailsMeal`. `@if status==0`. `details`. `@if approved`.
- `@if total`. **`approved`**. 

## B.6 Manage Payments (admin + own + view)
- `Add Payment`, `View Payment`, `My Payment`, **Food Advance**; admin `@if role` member select; **`Payment` type**; **`food_advance`**; `@if role`...; paymentStatus; `admin.payment...`; edit/delete `@if role in [1,2]`; PDF/Excel.
- **Food Advance `@if role [1,2]`**:
  - `foodAdvance` list; `Add Food Advance` admin member; `store` admin-approved + auto `Payment`;
  - **approve pending `foodAdvance/approve/{id}` `@if role [1,2]`** + auto `Payment`; **`@if status==0`**;
  - **Edit + Update `room_advance`... `foodAdvance/edit/{id}` + `update`**; `@if role [1,2]`; **food advance update**; 
  - `foodAdvance/view/{id}`; `@if`...

## B.7 Bills Management
- `View Bills`, `Add Bill`, `Bill Responsibilities`; admin member select; `bill-type` `room_rent`, `room_advance`, `food_advance`, `water`, `internet`, `electricity`, `gas`, `bua_moyla`, etc; **`cost_bearer`**; `applicable_member_ids`; `bill_type_responsibilities`; `@if role in [1,2]`; **`has_bill_responsibility`** menu; `bill.view`; `payment`; `room_advance`...

## B.8 Financial Management — menu `Financial Management`
- `Service Charges`, `Service Expenses`, `Extra Payments`; `@if role in [1,2]`; service charge; `rent_reduction`; `member_extra_payments`; etc.

## B.9 Meal Summary / Reports / Meal rate
- `Meal Summary` (`totalSummary`, admin/manager); `memberDetails`; `Meal rate Calculate` (`totalReports`); current month; `viewReports`; `downloadPdf/downloadExcel` `@if role in [1,2]`; `meal_rate`; `@if role`...

---

## 4. Common mechanics
- **Login/session/AuthCheck**: `member_id`, `role`, `user_status=1`; `auth.check`; `@csrf`; `member status`; **remember me**; last-page/`url.intended`.
- **`@if role in [1,2]`** = Manager+Super Admin for admin actions; **`@if role==1`** = Super Admin only (`Add Member`, `admin.delete`, `Update Password`, `changeRole`, Role/Menu).
- **member operates own** member-id checks; approved/pending rules; `@if status==0`.
- **cache**: `php artisan optimize:clear` after changes.

---

## 5. Role quick map

### Member (role 3)
| menu | কাজ |
|---|---|
| Dashboard | নিজের dashboard |
| Manage Food Expanse → Add/View | নিজের expanse add + view + edit pending + line edit |
| Manage Meal → Add/View | meal add + view + edit pending + fraction + details |
| Manage Payments → Add/View/My/Food Advance | payment + own + myPayment + food advance request + edit pending + refund info |
| Bills → View Bills | নিজের bill |
| Meal rate Calculate | report current month |
| My Profile | profile + photo + password |

### Manager (role 2)
| menu | কাজ |
|---|---|
| Dashboard | admin dashboard |
| Manage Members → View Member | view + edit member (NOT add/delete/password/role) |
| Room Management | rooms + assign + **room advance edit + refund** + remove |
| Food Item | add/edit/view food + category |
| Manage Food Expanse | add/edit/view + **approve** + line edit + add more + invoice edit |
| Manage Meal | add/edit/view + **approve (line-wise)** + delete + mealDetails + totals |
| Manage Payments | add/view/own + my + **Food Advance + approve + edit** + edit/delete payment + PDF/Excel |
| Bills | view/add + responsibilities + pay |
| Financial Management | service charges + expenses + extra payments |
| Meal Summary | total summary + memberDetails |
| Meal rate Calculate | report + PDF/Excel |
| My Profile | profile + photo + password |

> **Manager NOT** `Add Member`, `admin.delete member`, `Update Password`, `changeRole`, `Role & Menu`. (ঐগুলো **Super Admin role 1** only।)

---

## 6. Approval / edit-until-approved মূল নিয়ম
- **Meal**: pending `status=0`; member own edit; **approved `status=1` edit না**; **Manager/SuperAdmin approve** line-wise `mealStatus`; `@if status==0`.
- **Expanse**: pending `status=0`; member own line-item edit; **approved edit না**; **approve → auto payment `food_advance` when `cost_bearer=user`**; manager/admin edit.
- **Food Advance**: pending `status=0`; member own edit pending; **manager/superadmin approve** + auto `Payment`; **room advance refund/update** separate `room_advances`.
- **Room Advance**: `room_advances`; **edit amount/payment/notes stored**; **update resets refund to 0**; **refund stored**; amount exactly entered.

---

*Generated read-only manual; no application code was modified.*
