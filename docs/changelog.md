# Changelog

What changed in SchoolHub, newest first, in terms of what schools and the
platform owner notice. Housekeeping commits (formatting, type fixes) are
folded into the change they belong to. Add an entry with every release.

## 27 October 2026

- **Windows app: no more "You are offline" warning.** It saves on the
  computer and syncs later, so being offline does not matter there; the
  website keeps the warning.
- **Windows app licence protections.**
  - A licence is tied to the computer it is first used on (Windows'
    MachineGuid, `Machine`): copying SchoolHub's data folder to another
    computer does not copy the licence, a short code entered on a second
    computer is refused, and a sync link copied to another computer is
    refused. The platform owner moves a licence with Windows licences ->
    Move to another computer.
  - The latest date seen is also kept in a signed file outside the
    database (local app data), and the server's own time comes with every
    licence a sync brings; the clock check uses all of them.
  - A computer paid through the online account must sync at least every
    30 days: a warning a week before, then it locks until it syncs.
- **Windows app locked by a wrong computer date:** a pop-up over the faded
  page shows the computer's date beside the latest SchoolHub has seen,
  step-by-step how to correct the clock in Windows, and Check again.
- **A learner with fees records is never deleted.** Receipts (voided ones
  too) or bills: the learner's Delete button is greyed out with the
  reason, deleting several from the list keeps them and says who, and the
  model refuses it anywhere else; mark them Withdrawn, Transferred or
  Completed instead. In sync, such a learner deleted on the other side is
  kept and sent back.
- **Sync review list: what exactly was deleted.** A payment or expense
  deleted on one side is titled with its receipt or voucher, amount,
  learner and class, and date, and shows term, method, who paid,
  reference, who recorded it and whether it was voided. The online copy
  of one deleted on the computer is fetched in the same sync.
- **Windows app set up from online opens at once.** Once the online
  account is confirmed, the person is signed in and on the dashboard,
  unlocked (the licence comes with the answer); the first sync then runs
  from a banner at the top of the page (FirstSyncBanner) that says when
  all records are here, or that it waits for the internet.
- **Windows app setup, "Already on SchoolHub online":** checks the
  internet as soon as the tab opens and every few seconds
  (`/setup/online/check`), says plainly when there is none, and keeps
  Connect off until online SchoolHub can be reached.
- **Windows app setup:** pressing Connect or Set up shows a spinner and a
  "please wait" note (and cannot be pressed twice); a refused connect
  says why: no account with that email, an account of another school
  than the code's, or a wrong password.
- **Any staff member can set up the Windows app from online**, with their
  online email and password and the link code (not only the
  administrator; parents and learners cannot). The school's staff
  accounts come to the computer with their online passwords and roles,
  and stay updated at each sync, so everyone signs in there as online.
- **Windows app first run: "Already on SchoolHub online".** Besides
  setting up a new school, the first-run page takes the school
  administrator's online email and password and a link code (from
  Settings -> Windows app online, or from the platform owner: Schools ->
  Windows app link code, valid 7 days). The school is set up with its
  online details and licence code, the administrator signs in with the
  same password, and the first sync brings everything, licence included.
  The page fits the app's window without scrolling.
- **One payment covers both.** A Windows app linked to the school's online
  account follows the online subscription: each sync brings it a signed
  licence with the online plan, limits and paid-until date (free first
  term included; `LicenceIssuer::forOnlineAccount`), so no licence code is
  needed. A locked Windows app can still open Sync with online to link.
  Schools that only use the Windows app keep using licence codes.
- **Sign-in page:** the free-trial poster says "First term free" (it
  still said 30 days). In the Windows app the page leaves out what only
  works online (Back to home, the free-trial poster, emailed password
  resets, the note for parents) and says to ask the administrator for a
  new password.
- **The Windows download is back on the website**, offering SchoolHub
  for Windows 1.2.0 (short licence codes, sync with the online account).
- **The Windows app syncs with the school's online account, both ways.**
  Online, a School Admin makes a one-hour link code under Settings ->
  Windows app; in the Windows app, Settings -> Sync with online takes the
  code. It then syncs every 10 minutes while online (`sync:run`), or with
  Sync now. Release 1 covers the school's structure, learners and
  parents, staff, fees, payments, income and expenses, marks and report
  cards (`App\Services\Sync\SyncTables`). A record changed on both sides
  keeps the latest edit; one added on both sides with the same name
  (a class, a subject, a mark) becomes one record. A possible duplicate
  learner or staff member, the same admission number on two learners, a
  payment or expense of the same amount on the same date (whatever the
  receipt numbers) and a payment or expense deleted on one side are listed
  on the Sync page to decide, and wait until then. Receipts and vouchers
  made on a linked computer carry a W (RCT-W000016).
- **The Windows installer is built on GitHub.** Actions -> windows-app ->
  Run workflow, with a version (e.g. 1.1.0): GitHub's Windows machines run
  `desktop/build-windows.ps1` and publish `SchoolHub-Setup.exe` as a
  release. "test" publishes a pre-release to install and try (the
  website keeps offering the current version), "promote" then makes it
  the one the website offers, and "latest" does both in one go. No
  Windows computer is needed any more.

## 13 October 2026

- **Opening balances: bring each learner's balance over from the old
  system.** Student Accounts has an Opening balances sheet (every learner,
  ready for a balance column) and Import opening balances (upload, check,
  save). Debts and credits (-50000) come in as one "Opening balance (from
  previous system)" line per learner; uploading again replaces it, 0
  removes it. A school switching mid-term ticks "already charged this
  term's fees" and billing then leaves those learners' term alone. The
  check step names every row to fix and shows the totals owed and in
  credit to compare with the old system.
- A charge below zero now reads as a credit on statements (it showed no
  amount), and an opening credit pays for the van like money paid ahead.
- **Fixed: the staff import could be pointed at another stored file.** The
  page kept the checked file's path where the browser could change it, and
  the import deletes that file when done, so a crafted request could delete
  any private file, photos and signatures included. The path is now locked
  to the file the school uploaded (the opening balances import works the
  same way).
- **Google lists each public page once, and only the public pages.**
  schoolhubug.com now sends visitors (301) to the address APP_URL names
  (www.schoolhubug.com), and `/index.php/...` to the plain page, instead
  of showing the same pages twice. Sign-in, registration, both panels,
  documents and parent links carry `X-Robots-Tag: noindex`, so they stay
  out of search results (SearchEngineHints middleware).
- The old SaccoSys copy's `.html` pages that Google still listed (e.g.
  "Member Area — SaccoSys" at /features/member-area.html) now answer
  410 Gone, so Google drops them.
- The public pages tell search engines outright that DUALHUB SMC
  LIMITED made and publishes SchoolHub (SoftwareApplication data).
- **Fixed: editing an A-Level combination or a grading scale failed**
  ("qualifyColumn() on null"). Their subject and grade lists named the
  query `$q`, and Filament only hands it over as `$query`.
- **Fixed: sorting Payments by Receipt and Payroll by Month did nothing**
  (the same `$q` naming).
- A test now opens every add and edit form in both panels, so a form that
  cannot open fails the build instead of reaching a school.
- **Fixed: "Add subject" on a class failed to open.** Filament looked for
  `Subject::schoolClasses()`; the relationship is `classes()`.

## 1 October 2026

- **Short licence codes for the Windows app** (`FGDH-FWFH-2342-WETR`):
  the owner issues a code (free trial, term or year); the school types
  it with the dashes put in automatically; the app swaps it once, online,
  for the signed licence and works offline after. A code works for one
  school (open codes go to the first school that enters it; re-entering
  at the same school after a reinstall works). Even the free trial now
  needs a code: a new install is locked to its Licence page until one is
  entered. Long keys still work, for a school that can never get online.
- **Fixed: Import staff failed every time it opened.** A one-line
  `@php(...)` before the template's `@php ... @endphp` blocks broke the
  compiled view. A test now draws each step of the window.
- The Windows download is hidden on the website until the next version
  (`WINDOWS_DOWNLOAD_ENABLED`).

- **SchoolHub for Windows 1.0.0 released.** The installer
  (SchoolHub-Setup.exe, 134 MB, Windows 10/11 64-bit) is on GitHub
  Releases (v1.0.0), built with NativePHP by desktop/build-windows.ps1.
  The website offers it in a new "No internet? Run SchoolHub on your
  school computer" section on the home, Features and Pricing pages, a
  link under the home page's buttons, and the footer; the link always
  points to the newest release (`WINDOWS_DOWNLOAD_URL` to change it).

- **Windows app, phase 3: licences control payment.** The school's
  Licence page (Settings, Windows app) shows where it stands, the school
  name and code to send SchoolHub after paying (with a WhatsApp button),
  and a box for the key. Keys are signed with Ed25519 on the server
  (`licence:keygen`, `LICENCE_PRIVATE_KEY`) and checked in the app with
  the public key, without internet; a key only works for the school name
  and code it was issued for. The app reads its state only from valid
  keys, never from dates in its database: no key is the 30-day trial
  from setup, then the key's plan limits and end date, grace days, then
  locked (data kept). Setting the computer's clock back locks it until
  the date is corrected. The platform owner issues, shows and renews
  keys under Platform Management → Windows licences.

- **Windows app, phase 2: the desktop edition** (`APP_EDITION=desktop`;
  the online system is `server`, the default, and is unchanged).
  First run asks for the school and its administrator and signs them in
  (no email code or approval); there is only ever one school. The public
  website, sitemap, parents' links, demo form, registration and the
  platform owner's panel are not there. A Backups page (Settings) makes
  a backup and downloads it to save on a flash disk. Texts that cannot
  go out because the computer is offline wait in an outbox and are sent
  every five minutes once it is online (`sms:send-queued`); after the
  first connection failure the rest of a batch goes straight to the
  outbox. Undo delete now works on SQLite as well. Settings for the
  edition are in `.env.desktop.example`.
- **Windows app, phase 1** (pushed earlier today): month charts, backups
  and date-only values work on SQLite.

- **Website visitors** (platform owner only, Platform Management): visits
  and unique visitors to the public pages for the last 7, 30 or 90 days
  or 12 months, a visits-per-day chart, and the top countries, cities,
  pages, how visitors arrived (Google, WhatsApp, Facebook, other pages…)
  and devices. No IP address is stored; unique visitors are counted with
  a one-way daily code. Bots, link previews, prefetches and the owner's
  own visits are not counted. Visits are recorded after the page is
  sent and kept for two years. Countries and cities come from MaxMind's
  free GeoLite2 database on the server (`geoip:update`, weekly), once
  `MAXMIND_ACCOUNT_ID` and `MAXMIND_LICENSE_KEY` are set; until then the
  page explains how to switch them on.

- **Public pages: About, Features, Pricing, Help and Contact**, each with
  its own address, title and description so Google can list them as
  sitelinks, in the menu and the sitemap. They reuse the home page's
  sections, which now live in resources/views/site. The Contact page
  and footer show the phone (0782 863209), location (Wakiso, Uganda)
  and hours (Monday to Friday, 8 am - 6 pm), and the same details go to
  Google with the logo. A demo request returns to the page it was sent
  from. /about is now a real page.
- Fixed: Blade read "@context" in yesterday's Google business details as
  a directive, so that block was not valid JSON. It is now built in PHP
  and tested to parse.

- **Google shows the SchoolHub logo.** The site had no favicon.ico, so
  Google showed a plain globe beside it in results. It now has one
  (16/32/48px), a 48px icon, a canonical address on the public pages,
  the logo as the publisher's logo, a sitemap.xml (named in robots.txt),
  and the old website's /about and /privacy-policy, which Google still
  lists, redirect to the home page and the privacy section of the terms.

## 30 September 2026

- **Marks and exams revised.** Teachers submit finished mark sheets and
  the Director of Studies approves them or returns them with a note;
  approved sheets are final until reopened. New **Marks Progress** page
  shows every sheet of an exam (not started, being entered, complete,
  submitted, approved) with "approve all submitted". Mark sheets can be
  downloaded to Excel, filled offline and uploaded, or printed blank or
  filled. Results and report cards can be produced for one exam alone
  (mid-term reports). The Exams list warns when a term's weights do not
  add up to 100%.
- **Attendance** module: daily class register (present, absent, late,
  excused), text parents of absent learners, attendance report with
  Excel export, and the term's attendance on report cards.
- **Messages (SMS)** module: bulk SMS to all families, a class or stream,
  families owing fees, or staff, personalised with the learner's name,
  class or balance; sent in the background with a history.
- **Two-step sign-in** with an authenticator app, from each user's new
  profile page (recommended for the platform owner and bursars).
- Security headers on every page, HTTPS links in production, and new
  System health checks: HTTPS and secure cookie, log rotation, disk space,
  owner two-step sign-in.

- **Students by class chart** shows boys and girls side by side in each
  class (they were stacked, so a class of mostly one gender showed one
  colour), labels each class with its total ("S.1 (84)"), and counts
  "Male"/"FEMALE" typed in any case.

- **Server readings for the platform owner.** System health opens with a
  Server panel (CPU load, memory, swap, disk, database response and
  size, uptime), refreshed every 30 seconds, each marked fine, "Watch"
  or "High" with what to do. The platform dashboard shows CPU, memory,
  disk and database as cards, and a high reading counts toward System
  health's warning badge.

- **Student imports capture residency.** The template has a `residency`
  column filled with the school's own names (Day, Boarding...), and the
  import sets it, so imported learners are billed their day or boarding
  fees. An unknown name is listed at the check with the names to use; a
  blank leaves it unset.

- **Report Cards: search and filters.** Search the class by name,
  admission number or LIN (Search button or Enter), and filter by sex,
  residency and whether the class teacher's comment is written. "Print
  all" becomes "Print N shown" and prints just those learners. A
  "Loading report cards…" indicator shows while a class loads.

- **Filters show only the school's own records.** The Class, Section,
  Residency and Academic year filters on Students, Sections, Payments,
  Billing, Fee Setup, Fee Balances, Fee Reminders and Terms listed every
  school's entries (a secondary school saw another school's "Baby
  Class"). They now list only the school's own.
- **ID cards: search and more filters.** A search box with a Search
  button (students by name, admission number, LIN or SchoolPay code,
  across the whole school or within a class; staff by name, number, job
  or phone), filters for sex, residency and house (students), sex
  (staff), and "Ready to print / Missing details", with "Clear search
  and filters". A "Loading ID cards…" indicator shows while the cards
  are fetched.

- **Student imports respect the plan.** A file with more new students
  than the plan has room for is no longer part-imported: nothing is
  imported, and the check explains the limit (plan, students now, total
  needed), lists the plans that would fit, links the administrator to
  the Subscription page with the right plan marked, or says how many
  rows to remove. "Check again" re-checks the same file after an
  upgrade.

- **Import dates are day first.** Student and staff templates now write
  dates as DD-MM-YYYY, and imports read the ways Excel saves them:
  14-03-2012, 4-3-2012, 14/03/2012, 14-03-12, 14-Mar-2012, 2012-03-14
  or Excel's own date number. A date that does not exist (31-02-2012)
  is refused, and the message shows the value that could not be read.

- **Staff bulk upload**, like students: a CSV template with five example
  staff (teaching and support, paid by bank and by mobile money), then
  upload, check and import from the Staff page. Each row can carry the
  job, category, department, employment details, TIN/NSSF, starting
  salary and bank or mobile money details. Rows with problems are listed
  and skipped; staff numbers the school already has are left alone, so a
  file can be uploaded again.
- Staff numbers are now unique within each school, not across all
  schools, so two schools can both have "ST-001".

- **ID card template preview.** The Template window shows a sample card
  (Mugizi Adrian at Sample Secondary School), front and back, redrawn
  as the orientation, colours, validity and rules change, before
  anything is saved.
- **ID cards print one card per page.** The back of each card was pushed
  down by the on-screen spacing and spilt onto an extra page; front and
  back now each fill exactly one CR80 page, with no blank page at the
  end.
- ID Cards page: cards grow on large screens with the back beside the
  fronts, and shrink to fit on phones.

- **Report card template.** Each school sets how its report cards look,
  once, from the Template button on Report Cards: Classic, Modern or
  Compact design, main and accent colours, page border, lettering, its own
  report title, an extra header line, a footer and a faint logo
  watermark, and which parts are printed (photo, exam columns, positions,
  teacher initials, conduct, promotion, next term date, fees, comments,
  signatures, grading key). Schools that never set one get the standard
  design. Parents' online cards use the same template.
- **Sharing report cards checks the marks first.** Share with parents now
  lists every exam still without marks, class by class, and will not
  share until they are entered or the head ticks "Share anyway".

## 29 September 2026

- **System health** page for the platform owner: shows whether email, SMS,
  the queue worker, the scheduler and backups are really working, and what
  to change on the server if not.
- **Nightly backups** (`backup:run`) of the database and uploaded files,
  kept 14 days; failures are reported.
- The platform owner's password is no longer kept in the code.
- Deploys now restart the queue worker so it runs the new code.
- Development documentation (README and `docs/`).
- **Error management.** Friendly error pages for missing pages, no access,
  timed-out sessions, too many attempts, server errors and updates, with
  Back/Home buttons and a WhatsApp help link. Every unexpected error gets a
  reference such as `E-7K3Q9P` that users can quote. The platform owner
  gets **Error reports** (grouped, searchable by reference, resolve or
  reopen) and an email when an error is new or returns.
- **Photo uploads fixed.** Editing a student or staff photo no longer
  fails to upload; the crop is now square and saved as a normal JPEG.
- **Staff ID cards**, and **Identity Cards** became its own module with a
  new access switch under Settings → Users. Staff records gained a photo
  and date of birth.

## 28 September 2026

- **ID cards.** Student ID cards with preview, card-printer print and A4
  PDF export; printing is blocked until each card has what it needs.
  Redesigned into a school **Template**: landscape or portrait, the
  school's colours, validity, rules on a shared back, card numbers, issue
  and expiry dates.
- **School approval.** Self-registered schools wait for the platform
  owner's approval on their own Awaiting approval page.
- Registration no longer hangs when the mail server is slow.
- Phones: no more false "Error while loading page"; clear notices when the
  connection is lost.
- Cleaner Edit school page for the platform owner.

## 27 September 2026

- **Transport.** Van routes and fares billed per learner, transport paid
  first, collections report and route lists; its own module.
- **Quick admission** of a learner from one short screen, and a
  professional admission letter.
- Parent page with SMS receipts, marks autosave, global search, a phone
  navigation bar, SchoolPay codes shown as a way to pay.
- Student photos, signatures and finance receipts made private.
- Recommended Uganda set-up offered to new schools on first sign-in.
- Platform owner: who is online, today's activity, activity logs in the
  sidebar.
- Tests run on MySQL and deploys happen only after they pass.
- Logo and photo uploads no longer hang on iPhones.
- Password rules relaxed to 6 characters minimum.

## 26 September 2026

- Automatic deployment to the server on every push to `main`.
- Live password and email checks and a welcome email on registration.
- Plan prices lowered by about 20%.
- Refreshed landing page.

## 22 September 2026

- Finance, year-end promotion and per-user access control (modules).
- Self-registration, landing page, subscriptions and role dashboards.
