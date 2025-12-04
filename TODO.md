# Retheming Cinema App to Restaurant App

## Models
- [x] Rename Cinema.php to Restaurant.php and update class, fillables, relations
- [x] Rename Movie.php to Menu.php and update class, fillables, relations
- [x] Rename Schedule.php to Reservation.php and update class, fillables, relations
- [x] Rename Ticket.php to Order.php and update class, fillables, relations
- [x] Rename Promo.php to Promotion.php and update class, fillables, relations
- [x] Rename TicketPayment.php to OrderPayment.php and update class, fillables, relations
- [x] Update User.php relations if needed

## Controllers
- [ ] Rename CinemaController.php to RestaurantController.php and update methods
- [ ] Rename MovieController.php to MenuController.php and update methods
- [ ] Rename ScheduleController.php to ReservationController.php and update methods
- [ ] Rename TicketController.php to OrderController.php and update methods
- [ ] Rename PromoController.php to PromotionController.php and update methods
- [ ] Update UserController.php if needed

## Exports
- [ ] Rename CinemaExport.php to RestaurantExport.php and update
- [ ] Rename MovieExport.php to MenuExport.php and update
- [ ] Rename PromoExport.php to PromotionExport.php and update
- [ ] Update UserExport.php if needed

## Migrations
- [ ] Rename migration files and update table names and columns to match restaurant theme
- [ ] Update foreign keys accordingly

## Seeders
- [ ] Update UserSeeder.php with restaurant-related data
- [ ] Update DatabaseSeeder.php

## Views
- [ ] Rename and update admin/cinema views to restaurant
- [ ] Rename and update admin/movie views to menu
- [ ] Rename and update schedule views to reservation
- [ ] Rename and update ticket views to order
- [ ] Rename and update staff/promo views to promotion
- [ ] Update home, login, signup, welcome views with restaurant theme
- [ ] Update templates/app.blade.php

## Routes
- [ ] Update routes/web.php with new names and paths

## Other
- [ ] Update any hardcoded strings in views and controllers to restaurant theme
- [ ] Test all features: CRUD, relations, exports, charts, soft deletes, etc.
