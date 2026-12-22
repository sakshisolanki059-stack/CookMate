# CookMate – Setup Guide

## Prerequisites
- XAMPP with Apache and MySQL running
- PHP 8.0+ (with `gd` and `pdo_mysql` extensions)

## Setup Steps

1. **Copy files** — Copy this project folder to `C:\xampp\htdocs\cookmate_by_sakshii`

2. **Import database** — Open [phpMyAdmin](http://localhost/phpmyadmin), click **Import**, choose `database/cookmate.sql` (with UTF-8 character set), and click **Go**. The database, tables, and seed data will be created automatically. Safe to re-run.

3. **Add seasonal recipes** — Import `database/festival-feasts.sql` in phpMyAdmin to add the Christmas, Lent, and Easter recipes. This migration is safe to re-run.

4. **Start XAMPP** — Start both Apache and MySQL in XAMPP Control Panel. This project is configured for MySQL port `3307`.

5. **Open the site** — Visit [http://localhost/cookmate_by_sakshii/](http://localhost/cookmate_by_sakshii/)

## Default DB Config (config/database.php)
| Setting | Value |
|---------|-------|
| Host | `127.0.0.1` |
| Port | `3307` |
| Database | `cookmate` |
| User | `root` |
| Password | *(empty)* |

Change these only if your XAMPP MySQL has a different password.

## Images
Recipe photos are stored locally as optimized WebP images under `assets/images/recipes/`, so pages load quickly and do not depend on third-party hotlinks. Recipes without an available photo use their own SVG illustration, with the dish name and region. Image source and photographer information is recorded in `assets/images/image-credits.json`.

## Smart Suggestions & Optional Provider (config/ai_config.php)
By default (`AI_ENABLED = false`), CookMate uses fast, deterministic rule-based logic for taste customization, pantry matching, and Cooking SOS—and labels those results honestly as **Smart suggestions (rule-based)**.

If you want to connect an external LLM provider:
1. Open `config/ai_config.php`
2. Set `AI_ENABLED` to `true`
3. Set `AI_API_KEY` to your OpenAI or Gemini API key
4. Set `AI_PROVIDER` (`'openai'` or `'gemini'`) and `AI_MODEL` / `AI_API_URL` as appropriate

The key stays server-side and is never sent to the browser.

## Pages
| URL | Page |
|-----|------|
| `/` | Home |
| `/login.php` | Login |
| `/register.php` | Register |
| `/pages/recipes.php` | All Recipes |
| `/pages/search.php` | Smart Search |
| `/pages/recipe-details.php?id=N` | Recipe Details |
| `/pages/regional-dishes.php` | Regional Dishes |
| `/pages/pantry.php` | Kitchen Match (F1) |
| `/pages/cooking-mode.php` | Cooking Mode (F2) |
| `/pages/expiry-alert.php` | Expiry Alert (F3) |
| `/pages/portion-calculator.php` | Portion Calculator (F4) |
| `/pages/grocery-list.php` | Grocery List (F5) |
| `/pages/customize-taste.php` | Customize Taste (F6) |
| `/pages/cooking-sos.php` | Cooking SOS (F7) |
| `/pages/regional-stories.php` | Regional Stories (F8) |
| `/pages/difficulty.php` | Difficulty Levels (F9) |
| `/pages/budget-cooking.php` | Budget Cooking (F10) |
| `/pages/meal-planner.php` | Weekly Meal Planner |
| `/pages/substitutions.php` | Substitution Finder |


## Fixes in this version
- **Weekly Meal Planner crashed for logged-in users**: the `meal_plans` table was missing from `cookmate.sql`. It is now created.
- **Re-importing the SQL left old passport stamps behind** (`cook_log`, `meal_plans`, `substitutions` were not dropped). New users could inherit someone else's stamps. Fixed.
- **Kitchen Rescue ranking**: items you have that are expiring now count as "owned"; expired food is never suggested (it is shown as a warning); score is capped at 0-100; "Milk" no longer matches "Coconut Milk". 
- **Food Saved counter** was a fake number (`+₹45` default, stored only in the session, trusted from the browser). It is now calculated on the server from your real expiry items and stored in `cook_log.saved_inr`. Cooked dishes also remove the used items from Expiry Alert.
- **Double passport stamps**: pressing Next (or saying "next") repeatedly at the end logged the dish many times. Now logged once, with a 60-second server-side guard too.
- **Meal Planner -> Grocery** duplicated every item when sent twice. It now merges.
- **Data**: Gongura Mutton had no mutton and Ragi Mudde had no ragi (made them rank as "100% match"). Added.
- **Service worker** cached every page including logged-in pages. It now caches only static files and Cooking Mode recipes. Added PNG install icons and an offline page; theme colour matches the green brand.
- Added the **Substitution Finder** page.


## New in this version: more food, World Kitchen and daily-use features

**Content (database now has 174 recipes, all with step-by-step Cooking Mode)**
- 57 new Indian dishes across 25 states: snacks, breakfast, main course, desserts and a new *Beverage* category.
- **World Kitchen** (`pages/world-kitchen.php`): 49 world-famous dishes from 25 countries (pizza, sushi, tacos, croissant, paella, pad thai, baklava and more), grouped by country with continent filters. Recipes page has an Indian / World filter.
- 71 new ingredients with prices, so Budget Cooking, Pantry Match, Rescue and Meal Planner all work with the new dishes. (The Weekly Meal Planner auto-fill uses Indian dishes only.)

**Daily-use features**
| Feature | Page / API | What it does |
|---|---|---|
| One-tap *What's for dinner?* | home page, `api/dinner.php` | Uses Rescue ranking (pantry + expiring items + taste), skips dishes that clash with family profiles, "Another idea" button. |
| Daily nudge | home page, `api/nudge.php` | "Spinach expires tomorrow, cook X tonight", expired-food warning, tomorrow's tiffin. Optional browser notification while the site is open. |
| Leftover Remix | `pages/leftover-remix.php` | 9 leftovers x 3 ideas (27 quick ideas), some link to full cooking mode. |
| Tiffin Planner | `pages/tiffin-planner.php`, `api/tiffin.php` | Plan Mon-Sun tiffins. Download a calendar file (.ics) that adds a 9 PM reminder every night for tomorrow's tiffin. |
| Festival & Fasting | `pages/festival.php` | Filter by Navratri, Ekadashi, Diwali, Holi, Eid, Ganesh Chaturthi, Pongal, Onam, Durga Puja, Lohri, Christmas, Lent, and Easter. Toggles: fasting-friendly, no onion/garlic, Jain (no root vegetables). Filters read the real ingredient list. |
| Family Profiles | `pages/family.php`, `api/family.php` | Save allergies, dislikes and diet per person. Warning banner on every recipe and in dinner suggestions. |

**About reminders:** a website cannot send true background push notifications without a server and HTTPS. This project uses (1) the daily nudge card, (2) optional browser notification when the site is open, and (3) a real calendar reminder file for the Tiffin Planner.

## Photos: how to get HD pictures
The 106 new dishes use illustrated cards (SVG) until real photos are added. Your older photos are 540-960 px wide, which looks soft on big cards.
1. Create a free key at https://www.pexels.com/api/
2. In a terminal (Windows / XAMPP):
   ```
   set PEXELS_API_KEY=your_key_here
   C:\xampp\php\php.exe tools\upgrade_images.php            (preview, changes nothing)
   C:\xampp\php\php.exe tools\upgrade_images.php --apply    (downloads 1600 px WebP and updates the database)
   ```
3. Pexels allows about 200 requests per hour. Run it again later; finished recipes are skipped. Use `--all` to also replace photos that are already 1200 px+.
4. Always check each photo matches the dish. The tool only accepts confident matches and records credits in `assets/images/image-credits.json`.
