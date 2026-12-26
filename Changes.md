# Changelog identity switch plugin

## Release 3.1.5

* Template update
* License update

## Release 3.1.4

* Fixed issue #104
* Improved check for default setting
* Added template for bug reporting

## Release 3.1.3

* Fixed issue #104

## Release 3.1.2

* Fixed issue #102

## Release 3.1.1

* Only identity specific settings were saved (deleting all default settings before saving)
* On loading identity preferences during startup, defaults were added for each identity
* README.MD revised
* Fixed error using json_decode() during loading of configuration data
* Deleteing all configuration data, when no isw_labelis defined
* Added how to override global configuration parameters in 'config.inc.php'
* New configuration parameter 'isw_show_all_prefs'
* Bug fixed when entering only variable name im complex view
* Bug fixed when loading default variable with a value of null
* Loading defaults from default identity ignoring user preferences
* Using array_replace_recursive() indtead of array_merge() when loading configurations files to proper override sections specified
* Fixed issue #096
* Fixed issue #100
* Fixed issue #101

## Release 3.1.0

* Fixed localization problem for english translation
* 'isw_imap_ssl' renamed to 'isw_imap_auth'
* 'isw_smtp_ssl' renamed to 'isw_smtp_auth'
* 'isw_imap_language' added to IMAP connection
* 'cfg_imap_debug' moved to 'isw_imap_debug' to enable spevific connection debugging
* '%p' and '%u' will be set dynamically during SMTP connect
* Socket transport layer 'none' ignored
* 'isw_resfresh_interval' added to simple dialog
* Fixed forwarded/replied read/unread message flag bug
* Covering forward/redply of multiple messages
* Bug in 'identity_switch_menu' CSS fixed
* Debug log messages shortned
* License link error fixed
* Security fix GHSA-4wgm-cc47-jfqg applied
* Fixed bug in check_newmail() when no connection is established
* Lock sheme removed
* Moved some variables to RoundCube cache to avoid race conditions in ansynchroneous Ajax calls
*  Thus, parallel requests of different identities never overwrite each other,
*  and multiple sessions of the same user do not get in each other's way.

## Release 3.0.19

* Fixed localization error

## Release 3.0.18

* Bug fixed in saving 'isw_imap_delimiter' in simple view

## Release 3.0.17

* Removed 'cfg_' parameter from expert mode
* Bug in saving 'isw_imap_ssl' in simple view

## Release 3.0.16

* Pull request from CodeShakingSheep merged: Updated language files 
* Added typechecking for identity_switch_cfg::get() and identity_switch_cfg::set()
* Fixed testing notification error
* 'isw_smtp_auth_pw' removed
* Vixed some documentation errors in default.inc.php

## Release 3.0.15

* Top menu has now a relativ width
* SQL statement reqritten

## Release 3.0.14

* write_log() redeclared
* Stopping execution when called by ActiveSync command
* Stopping execution id default user email not available
* Now writing severe errors to errors.log (not error.log)

## Release 3.0.13

* MiMoHo: Added check of request token to avoid cross-site request forgery (CRRF)
* Error logging modified
* Error message now additionally written to RoundCube error log file
* Added exit if get() function fails on storage connect
* Catching underflow in check_flag()

## Release 3.0.12

* Dropped some SQL scripts

## Release 3.0.11

* Remove identity from drop down when deleted
* Updated flag checking
* Support for Larry and Classic skin removed
* Slicing of drop down menu moved to PHP
* Bug fix for "never check mail" 

## Release 3.0.10

* Catch ing call as CLI -> no initialization

## Release 3.0.9

* Added error message when using uknown skin

## Release 3.0.8

* Fixed bug when saving refesh interval for new mail check
* Documentation update

## Release 3.0.7

* Fixed bug when deleting multiple mails

## Release 3.0.6

* Fixed minor bug in "unseen update counter"
* Enhanced "unseen update counter on deletion of message

## Release 3.0.5

* Handling of '%p' and '%u' modified
* isw_imap_debug and isw_smtp_debug moved to global config
* Fixed bug when saving preferences in mail preference view
* Fixed some performance problems
* Moved new mail check from remote procedure calls (RPC) to ajax

## Release 3.0.4

* Allow empty isw_labels
* Fixed some array parsing error 
* Support for multidimensional array
* Switch to Ajax call for repainting identity list
* Checked locking of settings
* Dropdown list handling rewritten
* Fixed default_iid bug

## Release 3.0.3

* Bug fixed parsing of array preferences
* Bug fixed when storing passwords
* Accepting '%p' for isw_smtp_pass
* Impelement deletion of parameters

## Release 3.0.2

* Bug fixed when creating new identity

## Release 3.0.1

* Replace passwords with dummy characters
 
## Release 3.0.0

* Plugin rewritten.
* Oauth login prepared.

## Release 2.0.24

* #079 Hungarian langague translation added

## Release 2.0.23

* #031 Loading config.inc.php.dist before config.inc.php to prevent missing parameters

## Release 2.0.22

* #076 Changed INSTALL_PAATH 

## Release 2.0.20

* #074 Changed relative to absolute path

## Release 2.0.19

* #072 Meged pull request from n3storm

## Release 2.0.18

* Logging rewritten
* #071 Fixed bug 

## Release 2.0.17

* Enabled plugin to use any port available for asynchroneous background system

## Release 2.0.16

* Moved 'interval' parameter to domain configuration
* Fixed minor bug in configuration handling
* Logging modified to get a better insigth in processing
* Support for RoundCube 1.7
* Automatic creation of symlink in public_html directory to enable call of php scripts

## Release 2.0.15

* Added font-size für small dropdown
* Set position in dropdown selection list

## Release 2.0.14

* Bug fix

## Release 2.0.13

* Added switch for dropdown section size

## Release 2.0.12

* Removed Fixed issue #70

## Release 2.0.11

* Fixed issue #70

## Release 2.0.10

* Fixed copatibility errors with PHP 8.4.x

## Release 2.0.9

* Depreciated messages removed

## Release 2.0.8

* Typo in README.md
* Added contribution from Andrei Apostu

## Release 2.0.7

* Error in MySQL databse initial instructions

## Release 2.0.6

* Error in PostGres databse update instructions

## Release 2.0.5

* Error in handling of default user credentials

## Release 2.0.4

* Recover on_smtp_conect() function

## Release 2.0.3

* Fixing data base schemes

## Release 2.0.2

* Fixing data base schemes

## Release 2.0.1

* Now you can use seperate IMAP and SMTP credentials
* Enables saving of disabled identity
* Fixed sqlite problems

## Release 1.1.21

* Fixed issue #38
* Removed length field for MySQL fields

## Release 1.1.20

* Fixed missing 'enable' button

## Release 1.1.19

* Fixed PHP notice

## Release 1.1.18

* Fixed SQL error

## Release 1.1.17

* Changed: Updates on cache
* Fixed: INSERT into table

## Release 1.1.16

* Changed: Locking enhanced
* Changed: Imap user field now accepts 64 characters

## Release 1.1.15

* Fixed: Typo in compser URL
* Changed: Setting "newmail_check" to default, f no value is given

## Release 1.1.14

* Fixed: Temp. not possible to edit / create any identity

## Release 1.1.13

* Added; Work around if login user has no assigned identity

## Release 1.1.12

* Added: Additional inteer cast when loading parameter "refresh_interval" from RC
* Chaged: Removing # of unread mail from selected identity when switching

## Release 1.1.11

* Changed: Active identity is now also show in list of selctable identities

## Release 1.1.10

* Changed: Updates to menu bar

## Release 1.1.9

* Fixed: Typo in identity_switch_newmails.php:88

## Release 1.1.8

* Fixed: Typo in identity_switch_newmails.php:88
* Added: Object check in identity_switch.php:523
* Added: Sleep() call to create_menu() * was too fast

## Release 1.1.7

* Update: Mariadb version 10.6.19 support

## Release 1.1.6

* Fixed: Typo in identity_switch.php

## Release 1.1.5

* Added: Debug section in README.MD
* Added: Configuration parameter 'wait'

## Release 1.1.4

* Fixed: Closing stream error
* Added: Update of unseen couter from leaving identity 
* Added: Cast 'newmail_check' variable to integer

## Release 1.1.3

* Changed: Updating newmail count on identity switch improved

## Release 1.1.2

* Fixed: Typo in catch_newmails()

## Release 1.1.1

* Added: Possibility to create/edit default identity label for drop down menu
* Fixed: Saving notification mode for default identity 

## Release 1.1.0

* Changed: README.MD
* Changed: SQL scripts

## Release 1.1

* Changed: Preconfiguration of identity settings modified
* Fixed: Disabled identities now ignored
* Fixed: Unseen count sometimes wrong, when switching identity
* Fixed: Some typos in code
* Changed renamed from identy_switch to identity_switch
* Fixed: Modification / deletion of default identity in setting handled properly

## Release 1.0.45

* Fixed: 'Delay' not set in identity_switch_newmail.php

## Release 1.0.44

* Added: New mail check delay configuration parameter
* Fixed: Logging in identity_switch_newmail.php

## Release 1.0.43

* Fixed: php8.1-fpm.sock break down resulting in missing return records

## Release 1.0.41

* Fixed: PHP warning regarding missing special folders

## Release 1.0.40

* Fixed: PHP warning regarding missing special folders

## Release 1.0.39

* Fixed: PHP warning regarding missing special folders

## Release 1.0.38

* Fixed: Unssen counter return from catch casted to integer.

## Release 1.0.37

* Fixed: INSTALL_PATH in identity_switch_newmails.php

## Release 1.0.36

* Fixed: In classic skin, selection list of identities was not in foreground

## Release 1.0.35

* Fixed: INSTALL_PATH in identity_switch_newmails.php
* Changed: Position of dropdown in classic skin

## Release 1.0.34

* Added: Some more comments in config.inc.php.dist
* Fixed: In some cases "special folders" were empty. Fix will handle.

## Release 1.0.33

* Fixed: PHP Warning in identity_switch.php:363

## Release 1.0.32

* Changed: "imap_pwd" now 128 bytes long

## Release 1.0.31

* Fixed: Hostname instead of identity label in desktop test notification shown

## Release 1.0.30

* Added: Debug support extended
* Added: New mail check now waiting for data file

## Release 1.0.29

* Fixed: Loop error in ident_switch_newmail.php
* Fixed: Usage of special characters '%' for SMTP hosts in config/config.inc.php

## Release 1.0.28

* Added: Mentioning limitiations in README.md
 
## Release 1.0.27

* Fixed: 'interval' not loaded when creating new identity
* Fixed: Some config.php.dist parameter not set as default for identity

## Release 1.0.26

* Added: IMAP folder delimiter configuration parameter
* Added: Wildcard for domain in configuration parameter
* Fixed: Typo in README.md

## Release 1.0.25

* French translation provided by @rglemaire

## Release 1.0.24

* Fixed: Bug in preferences (identity edit)
* Fixed: Bug when trying to send mails with default identity

## Release 1.0.23

* Skipped

## Release 1.0.22

* Skipped

## Release 1.0.21

* Fixed: Minor bug in refresh interval
* Added: Debug configuration option

## Release 1.0.20

* Fixed: Special folder handling
* Fxied: "Check all folders" flag not accepted

## Release 1.0.19

* Fixed isse #14: Bug in composer.json

## Release 1.0.18

* Fixed issue #8: CodeShakingSheep pull request merged to fix MySQL DB table creation for migration from ident_switch plugin
* Fixed issue #9: Protocol selection for SMTP now possible
* Fixed issue #10: CodeShakingSheep pull request merged to fix ident_switch migration DB INSERT statement
* Fixed issue #13: PHP 8.1 warnings for 'show_real_foldernames'
* Fixed issue #13: PHP 8.1 warnings for unknown special folder names

## Release 1.0.17

* identityswitch menu is now automatically closed if user clicks somewhere on screen

## Release 1.0.15

* Bug fixed for 'show_real_foldernames'.
* Special message before record has been created added.

## Release 1.0.14

* Error message prefixed by "isw".
* If identity is set as default, hen disable identity_switch handling.
* If a new record is created, it is not possible to return any error message due to RoundCube design.
* Fixed some error messages.

## Release 1.0.13

* Thank to https://github.com/HLFH .
* type 'tsl' fixed to 'tls'.
* some README.MD types fixed.
* support for SMTP array in config.inc.php ($config['smtp_host']).

## Release 1.0.12

* 'dont_override' option documented.
* Bug fixed when changing standard identity name.
* Some bugs fixed when trying to edit identity record.

## Release 1.0.11

* Some typos fixed.

## Release 1.0.10

* When switching identity unseen counter update is forced.

## Release 1.0.9

* Notification handling slightly modified.

## Release 1.0.8

* Some fixes to README.md.

## Release 1.0.7

* Unseen count on active account moved to identity_switch_do_switch().

## Release 1.0.6

* Fixing some unread counter problems.
* Bug in SQlite and postgres SQL files.

## Release 1.0.5

* Some more changes to CSS file.
* Changed CSS and JS compressor.
* Creation of identity selection menu restricted to mail template.

## Release 1.0.4

* Function create_menu() moved back to identity_switch.php.

## Release 1.0.3

* Updates to CSS files.

## Release 1.0.2

* Updates to CSS files.

## Release 1.0.1

* SMTP not working properly for default account.

## Release 1.0.0

* Code completly rewritten.
* New-mail check added.
* Ntification about new mail added.

