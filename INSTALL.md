# How to add a game server list to your Joomla site

You don't need any technical experience. Just do the steps in order.

## What you need

- A website running Joomla 5 or newer.
- Your administrator user name and password.
- The file `mod_gameserverlistmonr.zip`.
- The address and port of your game server (for example `mc.myserver.com` and `25565`).

## 1. Download the file

1. Open <https://github.com/Yamiru/JM-GameServerlistMonR/releases>.
2. Under the newest version click **`mod_gameserverlistmonr.zip`**.
3. The file is saved to your **Downloads** folder.

Don't click "Source code (zip)", because Joomla can't install that one. Leave the zip packed.

## 2. Log in to Joomla

1. Type your website address in the browser and add `/administrator` at the end.
2. Enter your user name and password and click **Log in**.

## 3. Install the module

1. In the left menu click **System**.
2. Under **Install** click **Extensions**.
3. Open the **Upload Package File** tab.
4. Click **Or browse for file** and choose `mod_gameserverlistmonr.zip`.
5. Wait for the green message that the installation was successful.

## 4. Create the list

1. In the left menu click **Content**, then **Site Modules**.
2. Click **New**.
3. Click **Game Server List MonR**.
4. Type a heading into **Title**, for example `Our servers`.

## 5. Add a server

Open the **Servers** tab and click the green **+** button.

| Field | What to enter |
|---|---|
| **Game** | Pick the game from the list. |
| **Display name** | The name to show. May stay empty. |
| **Host or IP** | The server address, for example `mc.myserver.com` or `123.45.67.89`. |
| **Game port** | The port number. May stay empty for Minecraft, Rust, Counter-Strike, TF2, Garry's Mod, FiveM and TeamSpeak. |
| **Query port** | Leave empty unless your game host gave you one. |
| **Icon** | A picture. May stay empty. |

For Discord, choose **Discord (invite)** as the game, paste the invite link into **Host or IP** and leave the port empty.

Click **+** again to add another server.

## 6. Switch the module on

1. On the **Module** tab choose a **Position** on the right, for example `sidebar-right`. Position names depend on your template.
2. Set **Status** to **Published**.
3. Open **Menu Assignment** and choose **On all pages**.
4. Click **Save & Close**.

Open your website and you should see the server list.

## 7. Appearance (optional)

On the **Display** tab you can choose:

- **View:** list or cards.
- **Color theme:** for example Dark, Light or Steam.
- What is shown: map, player count, buttons.
- **Footer text:** your own text under the list.
- **Show credit link:** shows "Powered by MonR, a project by Yamiru". Off by default.

On the **Advanced** tab, **Refresh interval** sets how often the servers are checked. `300` means every 5 minutes.

Click **Save** after every change.

## If something does not work

| Problem | What to do |
|---|---|
| Nothing appears on the website | Check **Status = Published**, the **Position** and **Menu Assignment = On all pages**. |
| "No servers found" | Add a server on the **Servers** tab. For most games the port is required. |
| A server is **Offline** although it runs | Check address, port and game. Ask your web host whether outgoing TCP and UDP connections are allowed. |
| The data is old | Wait for the **Refresh interval** to pass (5 minutes by default). |
| The installation fails | Make sure you uploaded `mod_gameserverlistmonr.zip`, not "Source code (zip)". |

## How to uninstall

1. **System > Manage > Extensions**.
2. Find **Game Server List MonR** and tick it.
3. Click **Actions**, then **Uninstall**.

## Still stuck?

[Open an issue](https://github.com/Yamiru/JM-GameServerlistMonR/issues) and tell us your Joomla version, the game and the exact error text. Never post passwords there.
