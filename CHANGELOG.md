# Changelog

## Version 1.5.9 - December 29, 2026

**Security:**

- Require the right capability for the global colors, support email, license, layout library and presets AJAX actions, and check a nonce in the license, support email, layout library, presets and widget clone actions
- Prepare the database queries for post duplication and layout assignment
- Allow SVG uploads only for users who can manage options or post unfiltered HTML
- Reject template names that point outside the template folders

**Fix bugs:**

- Fix installing and updating a theme with a TemPlaza license key
- Fix fatal error when installing a theme from the Themes page on sites where the WordPress upgrader is not loaded
- Show the message of templaza.com when a license, theme or demo data request is refused
- Fix error 500 when saving global colors with Redux 4.5.20
- Fix fatal error on the front end before WordPress 6.8 and when Redux is not active
- Fix theme settings not applied on the first save
- Fix default header and footer when switching theme
- Fix Redux JS errors in the post editor
- Fix documentation link and help text of Custom CSS/JS

**Improvement:**

- Reduce file reads and database queries on every page (SCSS check and mega menu)
- Load GSAP only on pages that use it
- Hide the preloader as soon as the page is ready, and turn it off by default when the option was never saved
- Let browsers cache the scripts and styles of the plugin

**Added:**

- Add option "Host Google Fonts locally", enabled by default
- Add option "Load GSAP on every page" for custom code that uses GSAP

Changes of versions 1.2.3 to 1.5.8 are listed in the [releases](https://github.com/templaza/templaza-framework/releases).

## Version 1.2.2 - November 13, 2024

**Fix bugs:**

- Fix cursor enable and not choose value,
- Remove static user box in dealership page in mobile
- Fix change color svg icon in header
- Fix show wishlist icon

## Version 1.2.1 - October 12, 2024

**Fix bugs:**

- Fix add meta cap
- Fix error active plugin with tgmpa
- Fix html display in theme dashboard
- Fix quickview in archive advanced product
- Fix custom field display in archive advanced product

**Added**

- Add options for image module
- Add justify config for header stacked
- Add 7 styles cursor effect


## Version 1.2.0 - July 12, 2024

**Fix bugs:**

- Fix issue check post_max_size
- Fix issue license notice invalid

## Version 1.1.9 - June 26, 2024

**Fix bugs:**

- Fix style with Redux 4.4.13
- Fix issue warning with php8.2
- Fix issue with typography field
- Fix issue border-radius in layout
- Fix style3 custom field when has not image
- Fix issue color rgba field with global color value
- Fix issue with wp_head action & remove templates/head/custom.php file

**Improvement**

- Update UIkit v3.19.2
- Update download & install child package theme
- Update color for blog, sidebar, woo, advanced product
- Remove start index adv single slider
- Disables the flyout submenus for submenus on the redux's option panel

**Added**

- Add style3 single advanced product
- Add border radius blog thumb, fix logo text
- Add color for module breadcrumb and heading
- Add option fix group title in single advanced product
- Add option show description advanced product category
- Add maxwidth for layout box, add border radius for section

## Version 1.1.8 - February 15, 2024

**Fix bugs:**

- Fix issue install theme
- Fix issue of fields with redux v4.4.13
- Fix heading with woocommerce shop page
- Fix issue load widget of widget element
- Fix undefined multi_styles in typography
- Fix slideshow in single advanced product
- Fix single gallery shop woocommerce latest version

**Improvement**

- Update global colors
- Update Fontawesome 6
- Update UIkit v3.17.11
- Update import theme package
- Update style option disabled
- Update style2 single advanced product
- Update heading title for inventory page
- Update support The Event Calendar plugin.
- Edit style 3 custom field advanced product
- Modified UIkit twitter icon to x-twitter icon
- Auto change Woo filter button in small device
- Remove class hide for elements list of tz_layout field
- Update style single advanced product custom field in content
- Update clear database notice before importing the demo content
- Update option Load Other Font Weight & Style for body typography
- Update Advanced Product display prepend, append of text field and number field

**Added**

- Add option element
- Add span in button text
- Add class for grid column
- Add map in dealer listing
- Add style for event ticket
- Add style 7 advanced product
- Add option change with, height logo
- Add config for advanced product slider
- Add option show/hide Vendor product number
- Add login url, regiter url in settings/contact

## Version 1.1.6 - October 12, 2023

**Fix bugs:**

- Fix issue install theme
- Fix translate rental unit
- Fix copyright in template
- Fix warning generate color
- Fix term id in archive page
- Fix breadcrumb ap category child
- Fix with product has not category
- Fix display product type sold, contact
- Fix issue text-domain of row shortcode
- Fix issue load field value in lightbox
- Fix issue progress bar of demo import data
- Fix issue field required when edit element
- Fix issue warning parameter of woocomerce-style
- Fix issue text block doesn't display on front-end
- Fix issue menu dropdown effect of Justify horizontal menu
- Fix issue undefined array key reating of woocommerce helper
- Fix issue load switch field value when edit element setting
- Fix price display in archive adv product page when product type is false

**Improvement**

- Update dealer pages
- Update advanced layout 6
- Update style cart filter
- Update style dealer ship
- Update style badges product
- Update Form custom single advanced product
- Update css input type search advanced product search module
- Show ap category description
- Remove options not use in template
- Edit style dealer product page when no product

**Added:**
  
- Added some hooks
- Add Dealer options
- Add border social module
- Add Justify menu horizontal
- Add get a quote advanced product
- Add ui slider in single inventory
- Add setting product status for deader
- Add custom url for advanced product detail
- Add option show hide product sold in archive page
- Add option show introtext in element uiadvanced product
- Added hook templaza-framework/field/tz_layout/after_load for tz_layout field

## Version 1.1.5 - July 13, 2023

**Fix bugs:**

- Fix issue load js of fields
- Fix issue redux js when edit header & footer
- Fix Add to cart in detail product with open panel

**Improvement**

- Check plugin is active to display options in settings

## Version 1.1.4 - July 05, 2023

**Fix bugs:**

- Fix issue function_exists of ReduxFramework
- Fix issue init field required option when first loading
- Fix issue session
- Fix issue of tz_social field
- Fix issue post format
- Fix issue redux is not defined when add new post
- Fix issue Undefined property: ReduxFramework::$core_instance

**Improvement:**

- Update related slider
- Update share advanced product
- Update product sold & contact
- Update show icon in advanced product archive demo page
- Change color alpha in section
- Support elementor container element

**Added:**

- Added switch theme
- Add button action in layouts advanced product
- Add sticky option in advanced product single style1

## Version 1.1.3 - April 17, 2023

**Fix bugs:**

- Fix cart responsive
- Fix favicon in homepage
- Fix text domain translate
- Fix advanced product gallery
- Fix issue layout of megamenu
- Fix issue validate html & css
- Fix issue megamenu of sticky menu
- Fix social gap inherit in template
- Fix issue login icon for contact info
- Fix issue Register Icon option in templaza style
- Fix issue color rgba for border and typography fields
- Fix issue search in select field of tz_repeater field
- Fix issue save change json file when header change slug
- Fix issue option's languages for latest posts shortcode
- Fix issue generate option to shortcode with option value is array
- Fix issue select field failed to render: Redux_WordPress_Data::get()
- Fix issue empty value of font size & line height for typography field
    
**Improvement:**

- Update featured for post types
- Update contact for header block
- Update color & font style for social
- Update css for Menu item border option
- Update rental price for advanced-product
- Update Stacked Center Balance for header
- Update sort by html for advanced-product archive
- Update style for select field with multiple values
- Update icon image for advanced product custom field
- Update header block Contact & Social for Stacked header
- Update Select Category option for Latest Post shortcode
- Update padding option css for Stacked Divided header mode
- Update register option and enable location, email, login for contact info
- Update Stacked menu section padding & color for Stacked Seperated header mode
- Update name_bracket attribute and fix issue load array values for select field

**Added:**

- Added Breadcrumb color option
- Added Style list advanced product
- Added number post advanced product
- Added style 5 for advanced product
- Added list grid option advanced product
- Added overlay gradient background for section
     

## Version 1.1.2 - December 12, 2022

**Fix bugs:**

- Fix Product filter when using wpml
- Fix issue import demo data on local
- Fix logo in mobile when show header icon

**Improvement:**

- Update import (unzip) media files
- Update style loading product filter
- Update change image url from demo to current url
- Update extract media files when import demo content data

## Version 1.1.1 - November 10, 2022
    
- Fix backtotop padding setting

## Version 1.1.0 - November 10, 2022

**Fix bugs:**

- Fix color woo catalog
- Fix sticky in column settings
- Fix style keyword form search
- Fix issue uk-grid for row inner
- Fix issue import elementor data
- Fix issue undefined FS_CHMOD_DIR
- Fix issue redux undefined of metabox
- Fix issue nav tabs menu in dashboard
- Fix translate and add language file Templaza Framework
- Fix issue Visible On Phone Landscape of column setting
- Fix issue undefined $tz_class of breadcrumb shortcode
- Fix issue font update and font weight of typography field
- Fix issue fields required don't show when edit element setting
- Fix issue search in select field and change color in input of color_rgba field

**Improvement:**

- Update breadcrumb
- Update Header icon size
- Update preloader option
- Update sticky for column
- Update options social element
- Update border and padding for backtotop
- Update slider options latest post element
- Update mobile style for header stacked left
- Update grid layout expand-auto for row's grid
- Update icon view for advanced product style 4
- Update Heading Margin option for Heading element
- Update search elements when add element in layout
- Update Sticky header padding, show icon cart, search, user
- Update filter ajax option for advanced-product-filter gutenberg
- Update dialog display system requirement notice to continue import demo data
- Update column, max-height option and generate filter form in advanced-product-filter gutenberg

**Added:**

- Added tiny slider
- Added uipost style 1
- Added max width sticky menu
- Added Header stacked Left type
- Added style2 advanced product filter
- Added style 4 advanced product
- Added social color in social element
- Added style default advanced product in framework
- Added Border radius, position for element in design tab
- Added system requirement notice for demo importer page in back-end

## Version 1.0.9 - September 13, 2022

**Fix bugs:**
    
- Fix issue save setting options to file
- Fix icon header html

**Improvement:**

- Update sidebar background
- Update quickview advanced product style
- Update fontawesome v5.15.4
- Update UIkit v3.15.6
- Update scssphp library (compile scss) v1.11.0
- Update System Information and system requirement notice in back-end

## Version 1.0.8 - July 28, 2022

**Fix bugs:**
    
- Fix issue multiple redux localize script added.
- Fix issue load advanced-products-filter gutenberg block.
- Fix issue load custom post type options in settings

**Improvement:**

- Added element account, add options advanced product
- Change action buttons's tooltip of section, row, element to use UIkit tooltip.
- Update header and footer layout builder
- Update custom z-index option for section
- Supported import wpforms.

## Version 1.0.7 - May 09, 2022

**Fix bugs:**
    
- Fix issue save section with text block.
- Fix issue insert section which it isn't blank section.

## Version 1.0.6 - April 26, 2022

**Fix bugs:**

- Fix issue import menu.
- Fix issue import with elementor v3.6.4
- Fix text domain of portfolio post type.
- Fix issue Array to string conversion in css.php file.

**Improvement:**

- Add woo-filter and woo-account widgets.
- Add post-format metabox.
- Update hooks action for importer.
- Update advanced-products-filter gutenberg block.
    
## Version 1.0.5 - February 28, 2022

**Fix bugs:**

- Fix issue with redux v4.3.11

## Version 1.0.4 - January 15, 2021

**Fix bugs:**
    
- Fix issue gallery field in gutenberg.

**Improvement:**

- Update post type portfolio.

## Version 1.0.3 - January 04, 2021

- Update save and insert section.

## Version 1.0.2 - September 29, 2021

- Update import feature
