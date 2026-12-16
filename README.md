# NeonPlay — Gaming Website (PHP + MySQL)

এটি একটি সম্পূর্ণ Gaming Website: Modern Gaming UI (v1.8-এ এক গেমে একাধিক download file — APK/OBB/Patch/Graphics — আর 30 সেকেন্ডের preview video; v1.7-এ Home page-এ 3D animation, white & black design), Admin Dashboard, Game-এর ছবি Upload, User Login/Register, Advanced Search ও Category Filter, Admin-এর দেওয়া Download Link, এবং Mobile ও PC দুটোতেই চলা Responsive Design। সব Game-এর তথ্য MySQL Database থেকে আসে।

## যা যা আছে

- **Home Page:** Animated hero, Featured Games, Most Downloaded, Latest Games, Category তালিকা
- **Games Page:** Keyword Search, Category ও Platform (PC / Android / PlayStation / Xbox) Filter, Sort (Newest / Title A–Z / Most Downloaded), Pagination
- **Game Page:** Cover ছবি, Screenshot Gallery (প্রতি গেমে সর্বোচ্চ ৪টা screenshot), YouTube Trailer, Related Games, Category, Platform, Size, Version, Download সংখ্যা, Download বাটন
- **v1.7 (নতুন):** Home page-এ 3D animation — game card mouse/finger-এর দিকে হেলে, shine ও গভীর ছায়া আসে, hero-তে হালকা parallax, scroll-এ card একে একে ওঠে। শুধু Home page; অন্য page আগের মতোই। কোনো বাইরের library নেই, offline XAMPP-এও চলবে।
- **v1.6:** পুরো site-এর design এখন white & black-এর Black রূপ — কালো পটভূমি, সাদা লেখা ও সাদা বাটন (আগের neon রঙের design বদলে গেছে; গেমের cover ছবি আগের মতোই রঙিন দেখাবে)। v1.5-এর সব feature আছে: প্রতি গেমে ৪টা পর্যন্ত screenshot gallery, YouTube trailer link, Home page-এ Most Downloaded অংশ, আর Admin System Check-এ version দেখানো ও `install.php` থেকে গেলে সাদা border-সহ কালো সতর্কবার্তা। Database নিজে থেকেই update হয় — হাতে SQL চালাতে হয় না।
- **Download System (v1.8):** সবার জন্য খোলা — login ছাড়াই যে কেউ download করতে পারবে। Admin প্রতিটা game-এর জন্য **একাধিক ফাইল** যোগ করতে পারবে (APK, OBB, Patch, Graphics, ZIP বা নিজের নামে Other) — প্রতিটা ফাইল upload (সর্বোচ্চ 500 MB) অথবা URL, প্রতিটার আলাদা Download বাটন ও download সংখ্যা। সঙ্গে **30 সেকেন্ডের preview video** (MP4/WebM, সর্বোচ্চ 50 MB) game page-এ সরাসরি চলবে। পুরনো একটা ZIP/URL থাকলে সেটা নিজে থেকে list-এর প্রথম ফাইল হয়ে যাবে।
- **Login/Register:** নিরাপদ password (hashed), Profile থেকে password বদলানো
- **Admin Dashboard:** Game Add / Edit / Delete, ছবি Upload (JPG/PNG/WebP/GIF, সর্বোচ্চ 5 MB), Category যোগ/বদল/মুছা, User দেখা ও Admin বানানো/সরানো, মোট হিসাব (Games, Users, Categories, Downloads)
- **নিরাপত্তা:** Prepared statement, CSRF সুরক্ষা, Admin ছাড়া Admin পেজে ঢোকা যায় না, upload করা ফাইলে script চলতে পারে না

> শুরুতেই তিনটি কাল্পনিক demo game (Neon Racer, Galaxy Strike, Mystic Quest) থাকবে, যেগুলোর download link খালি। Admin থেকে এগুলো edit বা delete করে নিজের game বসাও।

## PC-তে XAMPP দিয়ে চালানোর ধাপ

1. **XAMPP install করো** (Apache Friends-এর website থেকে), তারপর XAMPP Control Panel থেকে **Apache** ও **MySQL** দুটোই **Start** করো।
2. `gaming-website-v1.2.zip` ফাইলটা XAMPP-এর `htdocs` folder-এর ভেতরে extract করো। Zip-এর ভেতরেই `gaming-website` নামে folder তৈরি আছে, তাই extract শেষে পথ হবে: `C:\xampp\htdocs\gaming-website\` — আর নাম বদলাতে বা folder সরাতে হবে না। Extract শেষে `gaming-website`-এর ভেতরে `admin`, `assets`, `includes`, `uploads` folder আর `index.php`, `install.php` ফাইল আছে কিনা দেখে নাও; না থাকলে zip-টা আবার extract করো।
3. `includes` folder-এ `config.sample.php` ফাইলটা copy করে নাম দাও **`config.php`**। XAMPP-এ সাধারণত default-ই চলবে: host `localhost`, database `gaming_website`, username `root`, password খালি (`''`)।
4. Browser-এ যাও: **http://localhost/gaming-website/install.php**
   - Installer নিজে database ও table তৈরি করে দেবে এবং demo data বসিয়ে দেবে।
   - তোমার **Admin username, email ও শক্ত password** দিয়ে Admin account তৈরি করো। (কোনো default password নেই।)
5. Install শেষ হলে **`install.php` ফাইলটা মুছে ফেলো** — এটি খুব জরুরি।
6. এবার **http://localhost/gaming-website/** খুলে Admin দিয়ে login করো, তারপর **Admin → Add Game** থেকে নিজের game যোগ করো।

> বিকল্প: চাইলে phpMyAdmin (http://localhost/phpmyadmin) থেকে `gaming_website` নামে database বানিয়ে `database.sql` ফাইলটা Import করেও শুরু করতে পারো; তারপর `install.php` দিয়ে Admin account বানাও।

## Game যোগ করা ও Download দেওয়া (ZIP ফাইল অথবা URL)

1. Admin দিয়ে login করে **Admin → Add Game**-এ যাও।
2. Game-এর **Title, Description, Category, Platform** লিখো। **Size** আর **Version** চাইলে নিজে লিখতে পারো (যেমন `2.4 GB`, `1.0`), আবার **খালি রেখে দিলে সাইট নিজে থেকে বের করে নেবে** — নিচের “Size ও Version auto-detect” অংশটা দেখো।
3. **Cover image:** PC থেকে ছবি বেছে upload করো (JPG/PNG/WebP/GIF, সর্বোচ্চ 5 MB)।
4. **Download source** থেকে যেকোনো একটা বেছে নাও:
   - **No download yet** — user-রা “coming soon” দেখবে।
   - **Download URL** — তোমার game ফাইলের link (https://…) বসাও।
   - **Upload ZIP file** — PC থেকে game-এর `.zip` ফাইল বেছে upload করো (সর্বোচ্চ 200 MB)। ফাইলটা সাইটেই নিরাপদে থাকবে এবং Download বাটন দিয়ে যাবে; সরাসরি link দিয়ে ফাইলটা খোলা যাবে না।
5. চাইলে **Featured game**-এ টিক দাও, তারপর **Add Game** চাপো।

Edit করার সময় ZIP বদলানো, সরানো, বা URL থেকে ZIP-এ (বা উল্টোটা) যাওয়া যাবে। Game delete করলে তার upload করা ZIP ফাইলটাও মুছে যাবে।

### Size ও Version auto-detect (v1.3)

**Size** বা **Version** ঘর খালি রেখে game save করলে সাইট নিজে থেকে মান বসিয়ে দেয়:

- **ZIP upload করলে:** Size আসে ZIP ফাইলের আসল size থেকে (যেমন `245 MB`)। Version খোঁজা হয় প্রথমে ZIP-এর ভেতরে — মূল folder-এ বা এক ধাপ ভেতরে থাকা `version.txt`, `VERSION`, `version.json` বা `manifest.json` ফাইলে; সেখানে না পেলে ফাইলের নাম থেকে (যেমন `game-v1.2.zip` → Version `1.2`)।
- **Download URL দিলে:** সাইট link-টার কাছে শুধু ফাইলের size জিজ্ঞেস করে (পুরো ফাইল download করে না); size পেলে সেটা বসে যায়। Version আসে link-এর ফাইলের নাম থেকে (যেমন `.../game-v4.5.zip` → `4.5`)। কোনো link size না জানালে ঘরটা খালি থাকে — game save আটকায় না।
- **নিজে লিখলে সেটাই থাকবে:** Size/Version ঘরে কিছু লিখলে auto-detect সেটা বদলায় না। Edit-এ নতুন ZIP বসালে আগের auto মানগুলো নতুন ফাইল অনুযায়ী নিজে থেকে হালনাগাদ হয়।

সবচেয়ে নির্ভরযোগ্য উপায়: game-এর ZIP বানানোর সময় ভেতরে একটা `version.txt` ফাইলে শুধু version-টা লিখে রাখো (যেমন `1.2.3`), অথবা ফাইলের নামে `v1.2` ধরনের অংশ রাখো।

> ⚠️ Download সবার জন্য খোলা — সাইটের link যার কাছে থাকবে, সে-ই download করতে পারবে। তাই শুধু নিজের তৈরি বা অনুমতি থাকা game-এর ZIP/link-ই যোগ করো। অন্যের copyright করা game দেওয়া আইনত ঠিক নয়।

## বড় ZIP ফাইল upload না হলে (XAMPP-এ php.ini ঠিক করা)

XAMPP-এর default সীমা ছোট থাকায় বড় ZIP upload আটকে যেতে পারে। এমন হলে:

1. XAMPP Control Panel-এ **Apache**-র পাশে **Config → php.ini** খোলো।
2. এই দুটো লাইন খুঁজে মান বাড়িয়ে দাও (যেমন 220M):
   - `upload_max_filesize = 220M`
   - `post_max_size = 230M`
3. ফাইলটা save করে XAMPP থেকে **Apache Stop করে আবার Start** করো।
4. আবার ZIP upload করে দেখো।

## আগের version থেকে v1.3-এ update করা

v1.2 থেকে **database-এর update নিজে নিজেই হয়** — phpMyAdmin-এ আলাদা করে SQL চালাতে হবে না। (package-এর `update-v1.1.sql` ফাইলটা শুধু রেফারেন্স হিসেবে রাখা আছে; চালানোর দরকার নেই।) v1.3-এও কোনো SQL লাগবে না।

1. `gaming-website-v1.3.zip` অন্য একটা folder-এ (যেমন Desktop-এ) extract করো।
2. Extract করা `gaming-website` folder-এর ভেতরের সবকিছু তোমার সাইটের folder-এ (`C:\xampp\htdocs\gaming-website\`) copy করে আগের ফাইলগুলো replace করো।
3. **`includes/config.php` আর `uploads/`-এর ভেতরের তোমার ছবি/ZIP যেমন আছে তেমনই রাখো** — copy করার সময় এগুলো মুছবে না। (নতুন package-এ `config.php` নেই, তাই replace-এ সেটা মুছবে না; তবু copy শেষে `includes/config.php` আছে কিনা দেখে নাও।)
4. Browser-এ সাইটটা একবার খোলো — database-এর দরকারি column নিজে নিজে যোগ হয়ে যাবে।
5. **Admin → Admin Dashboard**-এ **System Check** অংশটা দেখো: database column, upload folder আর PHP upload limit — সব “✅ OK” হলে game যোগ ও ZIP upload কাজ করবে। কোনো row-তে “⚠️ Needs fix” থাকলে সেখানেই ঠিক করার ধাপ লেখা আছে।
6. পরীক্ষা: ছোট একটা ZIP দিয়ে একটা game যোগ করো, তারপর URL দিয়ে আরেকটা; logout করে (guest হিসেবে) দুটোই download করে দেখো।

## Web Hosting-এ তোলার সংক্ষিপ্ত ধাপ

1. Hosting-এর File Manager বা FTP দিয়ে project-এর সব ফাইল `public_html`-এ upload করো।
2. Hosting panel থেকে একটি **MySQL database ও user** তৈরি করো এবং user-কে database-এর সব permission দাও।
3. `includes/config.php`-তে hosting-এর দেওয়া host, database name, username ও password বসাও।
4. Browser-এ `https://তোমার-domain/install.php` খুলে Admin account বানাও, তারপর **`install.php` মুছে ফেলো**।
5. `uploads/games` ও `uploads/games/files` folder-এ লেখার permission (সাধারণত 755 বা hosting অনুযায়ী) আছে কিনা নিশ্চিত করো, নইলে ছবি ও ZIP upload হবে না। বড় ZIP-এর জন্য hosting panel থেকে PHP-র `upload_max_filesize` ও `post_max_size` বাড়াতে হতে পারে।

## Folder পরিচিতি

- `index.php`, `games.php`, `game.php` — public page
- `register.php`, `login.php`, `profile.php` — user account
- `admin/` — Admin Dashboard (শুধু admin-এর জন্য)
- `includes/` — database connection, নিরাপত্তা ও shared code (`config.php` এখানে থাকে; কাউকে পাঠিও না)
- `uploads/games/` — upload করা cover ছবি
- `uploads/games/files/` — upload করা game ZIP ফাইল (সরাসরি খোলা যায় না; শুধু Download বাটন দিয়ে যায়)
- `database.sql` — MySQL database-এর গঠন ও demo data
- `update-v1.1.sql` — আগের version-এর database পরিবর্তনের রেফারেন্স (v1.2 থেকে এটা নিজে নিজে হয়; চালানোর দরকার নেই)
- `install.php` — প্রথমবার setup-এর জন্য; setup শেষে মুছে ফেলতে হবে

## সমস্যা হলে

- **“Setup needed” দেখালে:** `includes/config.php` ফাইলটা আছে কিনা দেখো (ধাপ ৩)।
- **Database connection failed:** XAMPP-এ MySQL Start আছে কিনা এবং `config.php`-র তথ্য ঠিক আছে কিনা দেখো।
- **ছবি upload হচ্ছে না:** ছবির size 5 MB-এর নিচে কিনা এবং `uploads/games` folder-এ লেখার permission আছে কিনা দেখো।
- **ZIP upload হচ্ছে না / “larger than this server allows”:** উপরের “বড় ZIP ফাইল upload না হলে” অংশ অনুযায়ী `php.ini`-তে `upload_max_filesize` ও `post_max_size` বাড়িয়ে Apache restart করো। ZIP-এর সর্বোচ্চ size 200 MB।
- **Game যোগ হচ্ছে না / “The game could not be saved”:** Admin Dashboard-এর **System Check** দেখো — database column বা upload folder-এর সমস্যা থাকলে সেখানে ধরা পড়বে। Error-এর সঙ্গে “Details:” লেখা থাকলে সেই লেখাটা ধরে সমস্যা বোঝা যাবে; না বুঝলে লেখাটা হুবহু কপি করে সাহায্য চাও (password বা `config.php` পাঠিও না)।
- **“Upload too large for this server” পেজ এলে:** ফাইলটা `post_max_size` সীমার চেয়ে বড়। উপরের php.ini ধাপ অনুযায়ী সীমা বাড়িয়ে Apache restart করো।
- **Admin password ভুলে গেলে:** phpMyAdmin থেকে `users` table-এ তোমার admin row মুছে দিয়ে আবার `install.php` চালিয়ে নতুন Admin বানাতে পারো (আগে `install.php` আবার upload করতে হবে, কাজ শেষে আবার মুছে ফেলো)।
