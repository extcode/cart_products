.. include:: ../../Includes.rst.txt

===============================================
Feature: cart#522 - Show product images in cart
===============================================

See `Issue extcode/cart#522 <https://github.com/extcode/cart/issues/522>`__

Description
===========

A product added to the cart remembers the first of its images, the cart shows
this image next to the title of the product.

Impact
======

cart shows the image only with its feature toggle ``cart.showProductImage``
enabled:

.. code-block:: php

   $GLOBALS['TYPO3_CONF_VARS']['SYS']['features']['cart.showProductImage'] = true;

cart_products stores the image with the product of the cart in any case,
the feature toggle only controls the output.

Products without an image are shown without an image as before.

.. index:: Frontend
