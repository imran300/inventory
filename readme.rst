NOTE: Do support me if you want new features in this Repo.
Paypal: https://www.paypal.me/imranshah300 

Deployment environment
----------------------

Before upgrading, provision these variables in the PHP worker environment.
Use the current values from the running installation. Preserve the exact
encryption key so existing encrypted values remain readable.

* Provide all four database settings together: ``INVENTORY_DB_HOST``,
  ``INVENTORY_DB_NAME``, ``INVENTORY_DB_USER`` and ``INVENTORY_DB_PASSWORD``.
  An explicitly empty password is accepted for legacy socket connections.
* Set ``INVENTORY_ENCRYPTION_KEY``. For a new installation generate a fresh
  random key and keep it stable across restarts and replicas.
* Set ``INVENTORY_SMTP_PASSWORD`` for email_settings ID 1 and
  ``INVENTORY_SMTP_PASSWORD_2`` for ID 2. Other IDs use the same numeric
  suffix convention. Keep the email and server details in the database.
  Verify delivery before clearing legacy password columns.

Alternatively, place a private file beside the project directory, outside
the web root. For a directory named ``inventory`` the path is
``../.inventory.env``. Use owner-only permissions (0600), one variable per
line with a JSON-quoted string after the equals sign. The file is read by
PHP directly. Process variables override local values. Supplying any
database variable in the process requires supplying the entire database
group there. Restart PHP workers after changing the environment.

For a fresh installation only, set ``INVENTORY_ENABLE_INSTALL`` to ``1``
and ``INVENTORY_ADMIN_PASSWORD`` to a unique password of 12 to 72 bytes
in the server process. Confirm it in the installer, then unset both
installer variables and restart the workers. Existing databases do not
need the installer.

###################
What is Kandi Inventory
###################
Kandi Inventory is a very simple and accurate inventory which can be used for any shop. 
Their are still many features remaining
but for now, it can be used and any one can customized it for their needs.

UPCOMING FEATURES: 

Database Backup (Done)
Sales Return (Done)
Purchase Return (Upcoming)
Profit & Loss Statement (Upcoming)

Laravel Version coming soon

##########################
YOUTUBE LINK 
############################
https://youtu.be/ycCV66xzqY8


Note: if you have any question, feel free to ask. 
Email: shahmian@gmail.com
Website: http://kelextech.com
