# Setting up Kiro Desktop + WooCommerce MCP — beginner walkthrough

Written for someone who has never used a code editor. Nothing is assumed. Do the
parts in order; each one works on its own, so you can stop after any part and
come back later.

**Time:** about 45 minutes total, most of it waiting for downloads.

**You do NOT need to install** Node.js, npm, Python, Git, Composer or anything
else. People mention those for other kinds of MCP setup. Yours needs none of
them, because your MCP server runs on your website, not on your laptop.

---

## Before you start — have these ready

- Your laptop (Windows or Mac both fine) with permission to install software
- Your GitHub login — the one for the `rajesh-sutariya` account
- Your WordPress admin login for propharmas.com
- Your Hostinger hPanel login
- The same login you use for Kiro right now

Throughout: **Windows users press `Ctrl`**, **Mac users press `Cmd`** (⌘). Where
I write `Ctrl + ,` a Mac user presses `Cmd + ,`.

---

# PART 1 — Create an empty GitHub repository

**Why this first:** the theme currently exists only inside my sandbox. This
repository is the bridge. Once the files are in it, you can get them **three**
different ways — download the zip in your browser, let Hostinger deploy them to
your live site, or open them in Kiro Desktop. One 2-minute job unlocks all three.
Nothing else in this guide works without it.

### Steps

1. Open your browser and go to **https://github.com/new**
2. If it asks you to log in, log in as `rajesh-sutariya`.
3. In the **Repository name** box type exactly:
   ```
   propharmas-theme
   ```
4. Leave **Description** empty.
5. Leave it set to **Public**.
   - A WordPress theme contains no passwords, so there is nothing to hide, and
     Public means Hostinger can fetch it with no key setup at all.
   - Private also works but adds an authorisation step later.
6. **Important:** under "Initialize this repository with", make sure
   **"Add a README file" is UNTICKED**. Leave "Add .gitignore" and
   "Choose a license" set to **None**. The repository must be completely empty.
7. Click the green **Create repository** button.
8. You'll land on a page showing setup commands. **Ignore all of it.** You don't
   need to run anything.
9. **Come back to our chat and tell me: "repo created".**

I will then push the theme into it, and confirm. That takes me under a minute.

### If I report that I can't push

It means my access is limited to specific repositories. Fix:

1. Go to **https://github.com/settings/installations**
2. Find **Kiro** in the list and click **Configure**
3. Under "Repository access", either choose **All repositories**, or choose
   **Only select repositories** and add `propharmas-theme`
4. Click **Save**
5. Tell me, and I'll retry

### Once I confirm the push — you can already download the zip

1. Go to `https://github.com/rajesh-sutariya/propharmas-theme`
2. Click on **powpills-v3.0-final.zip** in the file list
3. Click the **Download** button (or "Download raw file" — the ⤓ icon)

That solves the download problem you've been stuck on. You could stop here,
upload that zip in WordPress the old way, and be done. Parts 2–6 are about
making all future changes automatic instead.

---

# PART 2 — Install Kiro Desktop

### Steps

1. Go to **https://kiro.dev**
2. Click the **Download** button. The site should detect your system; if it
   offers a choice, pick:
   - **Windows** → the `.exe` installer
   - **Mac with Apple silicon** (M1/M2/M3/M4) → the **Apple Silicon / arm64** build
   - **Older Intel Mac** → the **Intel / x64** build
   - Not sure which Mac you have? Apple menu  → **About This Mac** → look at
     "Chip" or "Processor". If it says Apple M-anything, use Apple Silicon.
3. Run the downloaded file.
   - **Windows:** double-click the `.exe`. If Windows shows a blue
     "Windows protected your PC" box, click **More info** → **Run anyway**.
     Accept the licence, click Next through the installer, click Install.
   - **Mac:** open the `.dmg`, then drag the **Kiro** icon onto the
     **Applications** folder. Open Applications and double-click Kiro. If macOS
     says it can't verify the developer, go to
     **System Settings → Privacy & Security**, scroll down, and click
     **Open Anyway**.
4. Kiro opens and asks you to sign in. **Use the same login you use for Kiro
   right now** in the browser.
5. It may offer to import settings from VS Code. If you've never used VS Code,
   just click Skip / Continue.

You'll see a window with a sidebar on the left and a chat panel. That's it —
you're in. It looks like a developer tool, but you only ever need two things:
**File → Open Folder**, and the **chat box**.

---

# PART 3 — Get the theme onto your laptop

Pick **one** of these two. Option A is fewer clicks; Option B keeps future
updates automatic.

### Option A — download and unzip (simplest)

1. Download `powpills-v3.0-final.zip` from your repository (end of Part 1).
2. Create a folder somewhere easy, e.g.
   - Windows: `C:\Users\<you>\Documents\propharmas`
   - Mac: `/Users/<you>/Documents/propharmas`
3. Unzip the file into that folder. You should end up with
   `Documents/propharmas/powpills/` containing `style.css`, `functions.php`, etc.
4. In Kiro Desktop: **File → Open Folder** → select the `propharmas` folder →
   **Open**. If it asks "Do you trust the authors of the files in this folder?",
   click **Yes, I trust the authors** (they're your own files).

### Option B — let Kiro clone it (keeps it linked to GitHub)

1. In Kiro Desktop, open the chat panel on the right.
2. Type this and send it:
   ```
   Clone https://github.com/rajesh-sutariya/propharmas-theme.git into a folder
   in my Documents, then open it.
   ```
3. It will ask permission to run commands. Click **Allow** / **Run**.
4. If it asks you to sign in to GitHub, follow the prompts in the browser.

Either way, the theme files are now on your laptop and Kiro can edit them
directly. No more zips being passed back and forth.

---

# PART 4 — Turn on MCP in WooCommerce

This is done in WordPress, in your browser. Nothing on your laptop.

### Steps

1. Log in to **https://propharmas.com/wp-admin**
2. Go to **Plugins → Add New Plugin**
3. In the search box type: `MCP for WooCommerce`
4. Find the plugin by **WooCommerce / Automattic** and click **Install Now**,
   then **Activate**.
   - This plugin switches on WooCommerce's built-in MCP endpoint for you and adds
     a settings screen for keys and permissions. Doing it via the plugin is
     easier and safer than flipping the raw feature flag yourself.
   - You are on WooCommerce 10.6.2 and MCP arrived in 10.3, so your store already
     supports it.
5. Go to its settings screen. It will be under **WooCommerce → Settings**, on a
   tab named **MCP** (or similar — plugin menus move between versions).
6. On that screen:
   - Generate / create the **API key** or **token**. Copy it somewhere safe
     immediately — most plugins show a key **once only**.
   - Find the section that controls **which tool groups are allowed**.
     **Switch OFF anything to do with Orders and Customers.** More on why in
     Part 8. Leave Products and Content enabled.
   - Note the **endpoint URL** it shows you. It should look like:
     `https://propharmas.com/wp-json/woocommerce/mcp`

### ⚠️ Do this before moving on

**Take a screenshot of that settings screen** (with the key blurred or cropped
out) and send it to me in chat.

I'm being straight with you: I know the endpoint address and I know Kiro's
config format exactly, but I have **not** verified the precise authentication
format this specific plugin version expects — whether it's
`Authorization: Bearer <key>`, a consumer key/secret pair, or an OAuth sign-in.
Guessing would send you round in circles. One screenshot and I'll give you the
exact text to paste in Part 5.

---

# PART 5 — Connect Kiro Desktop to your store

### Step 1 — switch MCP on in Kiro

1. In Kiro Desktop press **`Ctrl + ,`** (Mac: `Cmd + ,`) to open Settings.
2. In the search box at the top type: `MCP`
3. Find the setting that enables MCP support and **tick it**.

### Step 2 — open the config file

1. Press **`Ctrl + Shift + P`** (Mac: `Cmd + Shift + P`). A command box opens at
   the top of the window.
2. Start typing: `Open workspace MCP config`
3. Click **Kiro: Open workspace MCP config (JSON)**.

A file called `mcp.json` opens. If it's brand new it will be empty or show `{}`.
Its real location is `.kiro/settings/mcp.json` inside the folder you opened.

### Step 3 — paste the configuration

Select everything in that file and replace it with this:

```json
{
  "mcpServers": {
    "woocommerce": {
      "url": "https://propharmas.com/wp-json/woocommerce/mcp",
      "headers": {
        "Authorization": "Bearer PASTE_YOUR_KEY_HERE"
      }
    }
  }
}
```

Replace `PASTE_YOUR_KEY_HERE` with your key from Part 4 — keep the word `Bearer`
and the space before your key, and keep the quote marks.

**Wait for my confirmation from your screenshot before relying on this block.**
If the plugin uses a different scheme, the `headers` part changes and I'll give
you the corrected version.

Formatting rules that trip everyone up:
- Every `"` must be a straight double quote, not a curly one. Typing directly
  into Kiro is fine; pasting from Word or Google Docs is not.
- No comma after the last `}` before a closing `}`.

### Step 4 — save

Press **`Ctrl + S`** (Mac: `Cmd + S`).

That's all. Kiro reloads MCP servers the moment you save — no restart, and you
don't lose your chat.

---

# PART 6 — Check that it worked

1. Look at the **Kiro panel** and find the **MCP servers** tab.
2. You should see `woocommerce` listed with a connected / green status.
3. Test it. In the chat box type:
   ```
   Using the woocommerce MCP server, list 5 products from my store with their
   names and prices.
   ```
4. If real product names come back — Avana, Cenforce, whatever you actually sell
   — it's working.

### If it doesn't connect

| What you see | What to do |
| --- | --- |
| Server not listed at all | The MCP setting in Part 5 Step 1 isn't ticked, or `mcp.json` wasn't saved |
| Red / failed status | Open the **Output** tab in the Kiro panel and choose **Kiro - MCP Logs** from the dropdown. Copy what it says and send it to me |
| 401 or "unauthorized" | The key or the header format is wrong — send me the screenshot from Part 4 |
| 404 or "not found" | The endpoint URL is different in your version. The plugin settings screen shows the real one |
| Times out | Your host's firewall or a security plugin (Wordfence, LiteSpeed) is blocking `/wp-json/`. Tell me and we'll work through it |
| A "Re-authenticate" button appears | Click it. Tokens expire; this is normal |

Genuine possibility worth knowing now: Kiro Desktop supports **public OAuth
clients only** (PKCE, no client secret). If this plugin turns out to need a
confidential OAuth client, desktop can't do it and we'd switch to the Kiro CLI,
which can. We'll know within minutes of trying.

---

# PART 7 — Get the theme live on propharmas.com

MCP does **not** do this. MCP talks to products, orders and settings — it cannot
write theme files. So the theme still needs its own route to your server. Set
this up once and every future change I make appears on the site by itself.

### Step 1 — remove the old theme copy

The folder Hostinger deploys into must be empty, and yours has the old v1.3
files in it.

1. WordPress → **Appearance → Themes**
2. Activate any other theme temporarily — your old HealthMart one is fine
3. Hover **PowPills Storefront** → **Theme Details** → **Delete**

Your site shows the old design for the next few minutes. That's expected. Google
is currently blocked from your site by `noindex` anyway, so no search traffic is
at risk while you do it.

### Step 2 — point Hostinger at the repository

1. Log in to **hPanel**
2. **Websites → Manage** on propharmas.com
3. In the left sidebar under **Advanced**, click **GIT**
4. Fill in:

   | Field | Value |
   | --- | --- |
   | Repository | `https://github.com/rajesh-sutariya/propharmas-theme.git` |
   | Branch | `main` |
   | Install path | `public_html/wp-content/themes/powpills` |

5. Click **Create**. Hostinger pulls the files across.
6. If you see a **Connect GitHub account** button, use it — newer hPanel versions
   sign in with GitHub so private repositories need no key.

### Step 3 — make it automatic

1. Still on the GIT screen, click **Auto-Deployment**. Hostinger shows a
   **Webhook URL**. Copy it.
2. Go to `https://github.com/rajesh-sutariya/propharmas-theme` →
   **Settings → Webhooks → Add webhook**
3. **Payload URL:** paste the Hostinger URL
4. **Content type:** choose `application/json`
5. Leave the trigger on the default ("just the push event")
6. Click **Add webhook**

Skipping this step is fine — you'd just click **Deploy** on the Hostinger GIT
screen whenever I tell you there's an update.

### Step 4 — activate

WordPress → **Appearance → Themes** → activate **PowPills Storefront**.

### Step 5 — confirm the right version is live

1. Open propharmas.com, right-click the page, choose **View Page Source**
2. Press `Ctrl + F` and search for: `style.css?ver=`
3. It must say **`ver=3.0.0`**

If it still says `1.3.0` or `2.1.0`, the old files are being served — clear your
caching plugin and Hostinger's LiteSpeed cache, then hard-refresh with
`Ctrl + Shift + R`.

---

# PART 8 — Safety rules. Please don't skip these.

### Never give MCP access to orders or customers

You sell medicines. Your orders table holds real names, addresses, and purchase
history that implies people's health conditions. Nothing in this project needs
that data. In the plugin's settings, switch those tool groups **off**. As a
second layer you can also add to your config:

```json
{
  "mcpServers": {
    "woocommerce": {
      "url": "https://propharmas.com/wp-json/woocommerce/mcp",
      "headers": { "Authorization": "Bearer YOUR_KEY" },
      "disabledTools": ["orders_list", "orders_get", "customers_list", "customers_get"]
    }
  }
}
```

(The exact tool names come from your plugin's settings screen — send me the
screenshot and I'll fill them in properly.)

### Treat the key like a password

It's write access to your store. Don't paste it into chat, a screenshot, a
support ticket, or a Google Doc. If it leaks, revoke it in the plugin's settings
and generate a new one.

### MCP changes are live immediately

There is no undo. If you ask for "update all product prices" it happens on the
real store. Before any bulk change, take a backup: hPanel → **Files → Backups**,
or a plugin like UpdraftPlus.

### The one thing to fix regardless

Every page on your site currently sends `noindex, nofollow` — Google is being
told to ignore your entire website. No theme or MCP setup changes that.

1. **Settings → Reading** → untick *Discourage search engines from indexing this site*
2. **Rank Math → Titles & Meta** → set Posts, Pages, Products and Product
   Categories to **Index, Follow**

This matters more than every design fix in this document combined.

---

# Quick checklist

```
PART 1  [ ] Created empty GitHub repo "propharmas-theme"
        [ ] Told me "repo created"
        [ ] Downloaded the zip (optional shortcut)

PART 2  [ ] Installed Kiro Desktop from kiro.dev
        [ ] Signed in with my usual Kiro login

PART 3  [ ] Theme files on my laptop
        [ ] Folder opened in Kiro Desktop

PART 4  [ ] Installed "MCP for WooCommerce" plugin
        [ ] Generated the API key and saved it somewhere safe
        [ ] Turned OFF orders + customers tool groups
        [ ] Sent screenshot of settings screen (key hidden)

PART 5  [ ] MCP enabled in Kiro Settings
        [ ] mcp.json pasted and saved

PART 6  [ ] "woocommerce" shows as connected
        [ ] Test question returned real product names

PART 7  [ ] Old theme deleted in WordPress
        [ ] Hostinger GIT configured
        [ ] Webhook added on GitHub
        [ ] Theme activated
        [ ] Page source confirms ver=3.0.0

PART 8  [ ] noindex/nofollow turned off
        [ ] Backup taken
```

---

## Where to stop if you run out of patience

**Do Part 1 only.** Two minutes, and you can download the zip and install the
theme the way you already know how. Everything after that is convenience, not
capability.

Parts 2–6 are what let me see your site and stop asking you to paste page source.
Part 7 is what stops you ever uploading a zip again.
