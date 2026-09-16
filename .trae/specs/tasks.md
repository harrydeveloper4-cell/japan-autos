# Marina Trader - Car Trading Platform - Implementation Plan

## Task 1: Laravel Project Setup & Configuration
- **Status**: `pending`
- **Priority**: high
- **Depends On**: None
- **Description**:
  - Fresh Laravel project create karna with composer
  - Environment configuration (.env) setup karna
  - Database connection configure karna (SQLite default for simplicity, MySQL option rahe)
  - Basic auth scaffolding setup karna (Laravel Breeze ya custom)
  - Tailwind CSS ya Bootstrap install karna styling ke liye
- **Acceptance Criteria Addressed**: AC-1
- **Test Requirements**:
  - `rule` TR-1.1: `php artisan serve` chala ke homepage successfully open ho; database connection error na aaye
  - `rule` TR-1.2: `/login` aur `/register` routes 404 nahi den; forms render hon
  - `rule` TR-1.3: Frontend assets (CSS/JS) properly load hon; page styling dikhe
- **Notes**: SQLite use karenge taaki extra MySQL setup ki zarurat na pade; option rahega switch karne ka

## Task 2: Database Migrations & Models
- **Status**: `pending`
- **Priority**: high
- **Depends On**: Task 1
- **Description**:
  - Users table mein role column add karna (buyer, seller, admin)
  - Cars table create karna: make, model, year, price, mileage, fuel_type, transmission, color, description, user_id (seller), status fields
  - Car_images table create karna: car_id, image_path
  - Orders/Inquiries table create karna: car_id, buyer_id, seller_id, message, status
  - Models create karna: Car, CarImage, Order with relationships
- **Acceptance Criteria Addressed**: AC-1, AC-2, AC-4, AC-5, AC-7
- **Test Requirements**:
  - `rule` TR-2.1: `php artisan migrate` run karne par saari tables successfully create hon
  - `rule` TR-2.2: Eloquent relationships work karen - User->cars, Car->images, Car->orders, User->orders (buyer/seller)
  - `rubric` TR-2.3: Schema design quality; scale 1-5; anchors 1=galat relations, 3=theek, 5=proper FK, indexes, normalized; threshold >=4; evidence: migration files aur tinker se relationship test
- **Notes**: Foreign key constraints aur indexes properly define karenge

## Task 3: Database Seeding with Sample Data
- **Status**: `pending`
- **Priority**: medium
- **Depends On**: Task 2
- **Description**:
  - Sample users create karna: 1 admin, 2 sellers, 2 buyers
  - 15-20 sample cars add karna different makes/models ke saath (Toyota, Honda, Nissan, BMW, Mercedes, etc.)
  - Har car ke liye 3-5 images (placeholder images use karenge)
  - Kuch sample orders/inquiries create karna demo ke liye
- **Acceptance Criteria Addressed**: AC-2, AC-3, AC-4, AC-5, AC-7
- **Test Requirements**:
  - `rule` TR-3.1: `php artisan db:seed` run karne par records successfully insert hon
  - `rule` TR-3.2: Cars listing page par kam se kam 10 cars dikhen
  - `rule` TR-3.3: Login credentials kaam karen (seeded users ke liye)
- **Notes**: Image placeholders ke liye picsum.photos ya unsplash se real jaisi car images use karenge URL ke through ya local storage

## Task 4: Main Layout, Header, Navigation & Footer
- **Status**: `pending`
- **Priority**: high
- **Depends On**: Task 1
- **Description**:
  - Main Blade layout file banana (resources/views/layouts/app.blade.php)
  - Header with navigation menu: Logo, Find Cars, Sell Your Car, How to Buy, About, Contact
  - User menu: Login/Register (guest ke liye), Dashboard, Logout (authenticated ke liye)
  - Footer with links, company info, social media icons
  - Mobile responsive navigation with hamburger menu
- **Acceptance Criteria Addressed**: AC-6, AC-8
- **Test Requirements**:
  - `rule` TR-4.1: Har page par header aur footer properly render hon
  - `rule` TR-4.2: Navigation links click karne par sahi pages khulen
  - `rubric` TR-4.3: Header/footer design quality; scale 1-5; anchors 1=bekaar, 3=acceptable, 5=professional, SBT jaisa feel; threshold >=4; evidence: screenshots
  - `rubric` TR-4.4: Mobile responsiveness; scale 1-5; anchors 1=toota hua, 3=chalta hai, 5=perfect; threshold >=4; evidence: mobile viewport check
- **Notes**: Modern clean design, SBT Japan layout ko inspiration lekar

## Task 5: Homepage with Featured Cars
- **Status**: `pending`
- **Priority**: high
- **Depends On**: Task 2, Task 4
- **Description**:
  - Hero section with search bar: Make, Model, Price Range selectors
  - Featured cars section: Latest/featured cars grid (4-6 cars)
  - "Why Choose Us" section with 3-4 key points
  - Popular makes/brands showcase
  - Call-to-action sections
- **Acceptance Criteria Addressed**: AC-3, AC-6
- **Test Requirements**:
  - `rule` TR-5.1: Homepage `/` par ghar ke cars dikhen, featured section render ho
  - `rule` TR-5.2: Hero search form submit karne par cars listing page par filters ke saath redirect ho
  - `rubric` TR-5.3: Homepage visual design; scale 1-5; anchors 1=sasta, 3=average, 5=premium look; threshold >=4; evidence: full page screenshot
- **Notes**: Car cards mein image, make-model, year, price, mileage dikhe

## Task 6: Cars Listing Page with Search & Filters
- **Status**: `pending`
- **Priority**: high
- **Depends On**: Task 2, Task 4, Task 5
- **Description**:
  - `/cars` route par listing page banana
  - Sidebar filters: Make (checkbox), Price range slider, Year range, Mileage range, Fuel type, Transmission
  - Sorting options: Price (Low-High), Price (High-Low), Year (Newest First), Mileage
  - Grid view with 3 columns (desktop), 2 columns (tablet), 1 column (mobile)
  - Pagination (12 cars per page)
- **Acceptance Criteria Addressed**: AC-3, AC-6
- **Test Requirements**:
  - `rule` TR-6.1: Filter apply karne par results sahi filtering ke saath update hon
  - `rule` TR-6.2: Pagination pages ke saath properly kaam kare
  - `rule` TR-6.3: Sorting change karne par order sahi ho
  - `rubric` TR-6.4: Filter usability; scale 1-5; anchors 1=confusing, 3=usable, 5=intuitive; threshold >=4; evidence: manual testing

## Task 7: Car Detail Page
- **Status**: `pending`
- **Priority**: high
- **Depends On**: Task 2, Task 4
- **Description**:
  - `/cars/{id}` route aur page banana
  - Image gallery: Main image with thumbnail carousel
  - Car details section: Specs table (make, model, year, mileage, fuel, transmission, color, price)
  - Description section
  - Seller information card (name, contact button)
  - Action buttons: "Buy Now", "Contact Seller", "Save to Favorites"
- **Acceptance Criteria Addressed**: AC-4, AC-5
- **Test Requirements**:
  - `rule` TR-7.1: Har car ki detail page sahi data ke saath render ho
  - `rule` TR-7.2: Gallery images click karne par main image switch ho
  - `rule` TR-7.3: "Contact Seller" button se inquiry form khule ya submit ho
  - `rubric` TR-7.4: Detail page layout; scale 1-5; anchors 1=messy, 3=ok, 5=well organized; threshold >=4; evidence: screenshot
- **Notes**: Related cars section bhi add kar sakte hain optional

## Task 8: Authentication Pages (Login/Register)
- **Status**: `pending`
- **Priority**: high
- **Depends On**: Task 1, Task 4
- **Description**:
  - Login page: Email, Password fields, Remember me checkbox, Forgot password link
  - Register page: Name, Email, Password, Confirm Password, Role (Buyer/Seller radio), Phone, Address
  - Form validation: Client side + Server side
  - Error messages properly display hon
  - Redirect after login based on intent
- **Acceptance Criteria Addressed**: AC-1
- **Test Requirements**:
  - `rule` TR-8.1: Naya user register kar sakta hai aur auto login hota hai
  - `rule` TR-8.2: Existing user correct credentials se login ho sakta hai
  - `rule` TR-8.3: Galat details dene par proper error messages dikhen
  - `rule` TR-8.4: Logout karne par session destroy ho aur homepage par redirect ho

## Task 9: Sell Your Car Form (Car Creation)
- **Status**: `pending`
- **Priority**: high
- **Depends On**: Task 2, Task 8
- **Description**:
  - `/cars/create` route banana (sirf authenticated sellers ke liye)
  - Form fields: Make, Model, Year, Price, Mileage, Fuel Type, Transmission, Color, Description
  - Multiple image upload feature (3-8 images)
  - Form validation (required fields, numeric values, image size/type validation)
  - Middleware check: Seller role required
- **Acceptance Criteria Addressed**: AC-2
- **Test Requirements**:
  - `rule` TR-9.1: Seller form submit kar sakta hai, car database mein save ho
  - `rule` TR-9.2: Images upload ho kar storage mein save hon, database mein paths store hon
  - `rule` TR-9.3: Buyer is route par jaane se redirect ho (403 ya home)
  - `rule` TR-9.4: Invalid form data par validation errors dikhen, save nahi hona chahiye
- **Notes**: Edit functionality optional hai, minimum scope mein sirf create

## Task 10: Buyer Dashboard
- **Status**: `pending`
- **Priority**: medium
- **Depends On**: Task 2, Task 8
- **Description**:
  - `/dashboard` (buyer view) - My Orders/Inquiries section
  - Order cards: Car image, title, seller name, order date, status, actions
  - My Favorites/Saved cars section
  - Profile quick info
- **Acceptance Criteria Addressed**: AC-5, AC-7
- **Test Requirements**:
  - `rule` TR-10.1: Buyer login karne par uske dashboard par uske orders/inquiries hi dikhen
  - `rule` TR-10.2: Order status (Pending, Approved, Rejected) properly display ho
  - `rubric` TR-10.3: Dashboard layout clarity; scale 1-5; anchors 1=confusing, 3=ok, 5=clear; threshold >=4

## Task 11: Seller Dashboard
- **Status**: `pending`
- **Priority**: medium
- **Depends On**: Task 2, Task 8, Task 9
- **Description**:
  - `/dashboard` (seller view) - My Listings section
  - Listing cards: Car image, title, price, views count, inquiries count, status, actions (edit/delete)
  - Received Inquiries/Orders section - buyer info, car, message, status
  - Quick stats: Total listings, Active listings, Total inquiries
- **Acceptance Criteria Addressed**: AC-2, AC-7
- **Test Requirements**:
  - `rule` TR-11.1: Seller dashboard par uski hi listings dikhen
  - `rule` TR-11.2: Uske cars aaye hue inquiries dikhen with buyer details
  - `rule` TR-11.3: Stats numbers actual data se match karen
  - `rubric` TR-11.4: Dashboard organization; scale 1-5; threshold >=4

## Task 12: Buy/Inquiry Flow Implementation
- **Status**: `pending`
- **Priority**: high
- **Depends On**: Task 7, Task 10, Task 11
- **Description**:
  - Car detail page se "Buy Now" button par click karne par order create
  - Order model mein entry: car_id, buyer_id, seller_id, status=pending
  - Seller dashboard par inquiry dikhe with approve/reject option
  - Buyer dashboard par status update dikhe
  - Success flash messages aur redirects
- **Acceptance Criteria Addressed**: AC-5, AC-7
- **Test Requirements**:
  - `rule` TR-12.1: "Buy Now" click karne par order record create ho
  - `rule` TR-12.2: Seller dashboard par nayi inquiry dikhe immediately
  - `rule` TR-12.3: Seller approve/reject kar sakta hai aur buyer dashboard par status reflect ho
  - `rule` TR-12.4: Guest user ko pehle login karne ke liye redirect kiya jaye

## Task 13: Static Pages (About, How to Buy, Contact)
- **Status**: `pending`
- **Priority**: low
- **Depends On**: Task 4
- **Description**:
  - About page: Company intro, mission, team info placeholder
  - How to Buy page: Step-by-step process (1. Find Car, 2. Contact Seller, 3. Confirm, 4. Complete Purchase)
  - Contact page: Contact form (Name, Email, Subject, Message), company address, phone, email
  - Contact form submit: Database mein save ya session flash (simple approach)
- **Acceptance Criteria Addressed**: AC-8
- **Test Requirements**:
  - `rule` TR-13.1: Sabhi pages `/about`, `/how-to-buy`, `/contact` successfully open hon
  - `rule` TR-13.2: Navigation menu se links kaam karen
  - `rule` TR-13.3: Contact form submit karne par success message dikhe

## Task 14: Final Testing & Polish
- **Status**: `pending`
- **Priority**: medium
- **Depends On**: All previous tasks
- **Description**:
  - Saare features ka end-to-end manual testing
  - Cross-device responsiveness check (mobile, tablet, desktop)
  - Broken links check
  - Flash messages, error handling polish
  - Demo data properly seed ho ya na ho check
  - Database seeding verify
- **Acceptance Criteria Addressed**: All ACs
- **Test Requirements**:
  - `rule` TR-14.1: Saare ACs independently verify hone
  - `rubric` TR-14.2: Overall site quality; scale 1-5; anchors 1=buggy, 3=acceptable, 5=professional; threshold >=4
  - `rubric` TR-14.3: User experience flow; scale 1-5; anchors 1=frustrating, 3=ok, 5=smooth; threshold >=4
- **Notes**: Final check before review
