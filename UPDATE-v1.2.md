# NeonPlay v1.2 Update — Game যোগ ও ZIP upload ঠিক করা

v1.2-এ দুটো সমস্যা ঠিক করা হয়েছে:

1. **Demo ছাড়া নতুন game যোগ হচ্ছিল না** — কারণ আগের database-এ ZIP-এর জন্য দরকারি column ছিল না। এখন সাইট খুললেই column নিজে নিজে যোগ হয়ে যাবে; **phpMyAdmin-এ আলাদা করে SQL চালাতে হবে না**।
2. **ZIP ফাইল upload হচ্ছিল না** — এখন Admin Dashboard-এ **System Check** দেখাবে server-এর upload সীমা কত, আর সীমা কম থাকলে ঠিক করার ধাপও সেখানেই লেখা থাকবে। বড় ফাইল সীমার কারণে আটকালে এখন পরিষ্কার error পেজ আসবে।

---

## Update করার ধাপ (সাইট ইতিমধ্যে চললে)

1. XAMPP Control Panel থেকে **Apache** ও **MySQL** Start আছে কিনা দেখো।
2. `gaming-website-v1.2.zip` ফাইলটা Desktop-এর মতো অন্য একটা জায়গায় extract করো। ভেতরে `gaming-website` নামে folder পাবে।
3. Extract করা `gaming-website` folder-এর **ভেতরের সবকিছু** (folder আর ফাইল সব) copy করে তোমার সাইটের folder-এ বসাও: `C:\xampp\htdocs\gaming-website\` — Windows জিজ্ঞেস করলে **Replace the files in the destination** বেছে নাও।
4. **এই দুটো জিনিস মুছবে না:**
   - `includes\config.php` (তোমার database সেটিংস; নতুন package-এ এই ফাইল নেই, তাই replace-এ মুছবে না — তবু copy শেষে আছে কিনা দেখে নাও)
   - `uploads\` folder-এর ভেতরে তোমার upload করা ছবি ও ZIP
5. Browser-এ সাইটটা খোলো: **http://localhost/gaming-website/** — database-এর দরকারি column এই প্রথম খোলাতেই নিজে নিজে যোগ হয়ে যাবে। কোনো SQL চালাতে হবে না।
6. Admin দিয়ে login করে **Admin Dashboard** খোলো। সেখানে **System Check** অংশটা দেখো:
   - **Database columns** — “✅ OK” থাকতে হবে।
   - **Upload folder** (`uploads/games` ও `uploads/games/files`) — “✅ OK” থাকতে হবে।
   - **PHP upload limits** — “⚠️ Needs fix” থাকলে নিচের php.ini ধাপটা করো।
7. পরীক্ষা করো:
   - **Admin → Add Game** থেকে ছোট একটা ZIP ফাইল দিয়ে একটা game যোগ করো।
   - তারপর **Download URL** দিয়ে আরেকটা game যোগ করো।
   - Logout করে (guest হিসেবে) দুটো game-ই **Download** করে দেখো — login ছাড়াই নামার কথা।

## PHP upload সীমা বাড়ানো (System Check সতর্ক করলে)

1. XAMPP Control Panel-এ **Apache**-র পাশে **Config** বাটনে click করে **php.ini** খোলো।
2. এই দুটো লাইন খুঁজে মান বদলে দাও:
   - `upload_max_filesize = 220M`
   - `post_max_size = 230M`
3. ফাইলটা save করো।
4. XAMPP থেকে **Apache Stop** করে আবার **Start** করো।
5. Admin Dashboard-এর System Check আবার দেখো — “✅ OK” এলে বড় ZIP (সর্বোচ্চ 200 MB) upload করা যাবে।

## Folder ঠিক আছে কিনা (preflight check)

Update শেষে `C:\xampp\htdocs\gaming-website\`-এর ভেতরে এগুলো থাকতে হবে:

```text
gaming-website\
  admin\            (index.php, game_add.php, game_edit.php, ...)
  assets\           (css, js, img)
  includes\         (config.php, config.sample.php, functions.php, schema.php, ...)
  uploads\
    games\          (cover ছবি)
      files\        (upload করা game ZIP)
  index.php
  games.php
  game.php
  download.php
  login.php
  register.php
  install.php       (setup শেষ হলে মুছে ফেলবে)
  database.sql
  README.md
```

কোনো folder বা ফাইল না থাকলে zip-টা আবার extract করে copy করো। বিশেষ করে `includes\functions.php` না থাকলে সাইট খুলবে না।

## একদম নতুন করে install করতে চাইলে

1. `gaming-website-v1.2.zip` সরাসরি `C:\xampp\htdocs\`-এর ভেতরে extract করো — `gaming-website` folder নিজে নিজে তৈরি হবে, নাম বদলাতে হবে না।
2. `includes` folder-এ `config.sample.php` copy করে নাম দাও `config.php`।
3. **http://localhost/gaming-website/install.php** খুলে Admin account বানাও (username 3–30 অক্ষর, password কমপক্ষে 8 অক্ষর)।
4. **`install.php` ফাইলটা মুছে ফেলো।**
5. Admin Dashboard-এর **System Check** দেখে নাও, তারপর game যোগ করো।

## সমস্যা হলে

- **“The game could not be saved. Details: ...”** — Details-এর লেখাটা হুবহু কপি করে পাঠাও; সেটা দেখে কারণ বোঝা যাবে। Admin password বা `config.php` কখনো পাঠিও না।
- **“Upload too large for this server”** — ফাইলটা server-এর `post_max_size` সীমার চেয়ে বড়; উপরের php.ini ধাপটা করো।
- **System Check-এ upload folder “Needs fix”** — `uploads\games\files` folder আছে কিনা দেখো; না থাকলে File Explorer-এ বানিয়ে page reload করো।
