# Marina Trader - Car Trading Platform - Product Requirements Document

## Overview
- **Summary**: SBT Japan jaisa ek car trading website banana hai jisme users cars dekh sake, search kar sake, buy kar sake aur apni cars sell kar sake. Laravel + Blade use hoga.
- **Purpose**: Used cars ke liye ek online marketplace provide karna jahan buyers aur sellers interact kar sake.
- **Target Users**: 
  - Buyers jo used cars kharidna chahte hain
  - Sellers jo apni cars bechna chahte hain
  - Admin jo platform manage karega

## Goals
- Professional car listing aur search system banana
- User authentication system implement karna (Login/Register)
- Buyers ko cars browse, filter, aur purchase karne ki facility dena
- Sellers ko apni cars list karne ki facility dena
- Responsive aur user-friendly interface banana

## Non-Goals
- Real payment gateway integration (sirf order/purchase flow simulation)
- International shipping calculator ya logistics integration
- Live bidding system
- Multi-language support (sirf English mein)
- Admin panel ki full advanced features

## Background & Context
- Reference website: https://www.sbtjapan.com/ - Japanese used car exporter
- User ne choose kiya: Laravel + Blade stack, Car Listings + Buy/Sell, Local Database (SQLite/MySQL), User Authentication
- Empty project directory hai, fresh setup start hoga

## Functional Requirements
- **FR-1**: User Authentication - Register, Login, Logout functionality
- **FR-2**: Car Listing - Users (sellers) cars add kar sake with details (make, model, year, price, mileage, images, description)
- **FR-3**: Car Browse/Search - Homepage par featured cars dikhen aur users cars ko filter/search kar sake (make, model, price range, year)
- **FR-4**: Car Detail Page - Har car ki full details dikhe with images, specs, seller info
- **FR-5**: Purchase/Inquiry Flow - Buyer car purchase ke liye request bhej sake ya inquiry kare
- **FR-6**: User Dashboard - Buyers aur sellers ke liye alag dashboard - apni listings, orders, inquiries dekh sake
- **FR-7**: Static Pages - About, How It Buy, Contact, Support pages
- **FR-8**: Navigation - Proper header, footer, aur responsive menu
- **FR-9**: Image Upload - Car add karte waqt multiple images upload karne ki facility

## Non-Functional Requirements
- **NFR-1**: Responsive Design - Mobile, Tablet, aur Desktop sab pe properly dikhe
- **NFR-2**: Fast Loading - Pages 3 seconds se zyada nahi lena chahiye
- **NFR-3**: Secure - Passwords hashed store hon, CSRF protection ho, input validation ho
- **NFR-4**: Code Quality - Laravel conventions follow karne, proper MVC structure
- **NFR-5**: Database Performance - Proper indexing ke saath queries optimized hon

## Constraints
- **Technical**: Laravel 10+ latest stable version, Blade templates, MySQL/SQLite database, Tailwind CSS ya Bootstrap styling ke liye
- **Business**: Sirf user-facing features, limited admin functionality, payment simulation only
- **Dependencies**: Composer, PHP 8.1+, Node.js/NPM for frontend assets

## Assumptions
- Local development environment mein PHP aur Composer already installed hain
- Sample cars data database seed ke through populate hoga demo ke liye
- Purchase flow mein sirf order create hoga, actual payment nahi hoga
- Car images ke liye local storage use hoga (public directory)

## Acceptance Criteria

### AC-1: User Registration & Login Works
- **Type**: `rule`
- **Given**: Koi naya user hai
- **When**: Wo register page par jata hai aur apni details fill karke submit karta hai
- **Then**: Uska account create ho jata hai aur wo login ho jata hai; existing user email/password se login kar sakta hai
- **Pass Condition**: Register form submit karne par user authenticate hokar dashboard par redirect ho; invalid credentials par error dikhe
- **Evidence**: Browser mein register aur login flow test karna; database mein user record check karna

### AC-2: Car Add/Listing Feature
- **Type**: `rule`
- **Given**: User logged in hai aur seller hai
- **When**: Wo "Sell Your Car" page par jata hai aur car details (make, model, year, price, images) fill karta hai
- **Then**: Car listing save ho jati hai aur listings mein dikhne lag jati hai
- **Pass Condition**: New car form submit karne par `cars` table mein record create ho; images upload ho jayein; car listings page par car dikhe
- **Evidence**: Dashboard se new car add karke listings page par verify karna

### AC-3: Car Search & Filter
- **Type**: `rule`
- **Given**: Homepage ya cars listing page open hai
- **When**: User car make, price range, ya year filter select karke search karta hai
- **Then**: Sirf matching cars hi results mein dikhen
- **Pass Condition**: Toyota select karne par sirf Toyota cars dikhe; price range set karne par us range ke andar wali cars hi dikhen
- **Evidence**: Filters apply karke results check karna

### AC-4: Car Detail Page
- **Type**: `rule`
- **Given**: User car listing mein kisi car card par click karta hai
- **When**: Detail page open hota hai
- **Then**: Car ki saari details (make, model, year, price, mileage, description, images, seller info) saaf dikhe
- **Pass Condition**: Car detail route (`/cars/{id}`) par gadi ki sab fields sahi values ke saath render hon; gallery images visible hon
- **Evidence**: Kisi car ki detail page visit karke sab data verify karna

### AC-5: Purchase/Inquiry Flow
- **Type**: `rule`
- **Given**: Buyer logged in hai aur kisi car ki detail page par hai
- **When**: Wo "Buy Now" ya "Inquire" button click karta hai
- **Then**: Ek order/inquiry record create ho jata hai; buyer aur seller dono ko apne dashboards par dikhe
- **Pass Condition**: Button click par `orders` table mein entry bane; buyer dashboard aur seller dashboard dono mein order dikhe
- **Evidence**: Purchase action perform karke database aur dashboards verify karna

### AC-6: Responsive UI
- **Type**: `rubric`
- **Dimension**: Mobile aur desktop dono par UI quality
- **Scale**: 1-5
- **Anchors**: 1 = Layout toot jata hai, text overlap hota hai; 3 = Thik-thak sab dikhe lekin thoda awkward hai; 5 = Perfect responsive, sab devices pe clean aur professional
- **Pass Threshold**: >= 4
- **Evidence**: Browser dev tools mein mobile (375px), tablet (768px), aur desktop (1280px) resolutions check karna

### AC-7: Dashboard Separation
- **Type**: `rule`
- **Given**: User login hai
- **When**: Dashboard visit karta hai
- **Then**: Seller ko apni listed cars aur unke inquiries dikhen; Buyer ko apne orders/inquiries dikhen
- **Pass Condition**: Seller dashboard par "My Listings" section dikhe; Buyer dashboard par "My Orders" dikhe; respective counts sahi hon
- **Evidence**: Alag-alag type ke users login karke dashboard content verify karna

### AC-8: Static Pages Accessible
- **Type**: `rule`
- **Given**: Website live hai
- **When**: User navigation menu se About, How to Buy, Contact pages par jata hai
- **Then**: Pages successfully open hon aur proper content dikhe
- **Pass Condition**: `/about`, `/how-to-buy`, `/contact` routes 404 nahi dete; pages render hote hain navigation links se ja sakte hain
- **Evidence**: Navigation links click karke har page verify karna

## Open Questions
- [ ] Koi specific car brands ya categories focus karni hain?
- [ ] Admin panel chahiye ya basic seller/buyer roles kaafi hain?
