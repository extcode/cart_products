.. include:: ../../Includes.rst.txt

========================================================================
Feature: cart#522 - Link from the cart to the detail page of the product
========================================================================

See `Issue extcode/cart#522 <https://github.com/extcode/cart/issues/522>`__

Description
===========

A product added to the cart remembers its detail page, the cart links the
title of the product to it. The detail page is

#. the product page (page type 183) of the product,
#. the page for the detail view set in the category of the product,
#. or the page the product was added to the cart from, together with the plugin
   showing the product there.

For the last case the partial ``Product/CartForm`` sends the page and the
plugin in the hidden fields ``tx_cart_cart[detailPageUid]`` and
``tx_cart_cart[detailPluginName]``.

Impact
======

cart shows the link only with its feature toggle ``cart.linkProductToDetailPage``
enabled:

.. code-block:: php

   $GLOBALS['TYPO3_CONF_VARS']['SYS']['features']['cart.linkProductToDetailPage'] = true;

cart_products stores the detail page with the product of the cart in any case,
the feature toggle only controls the output.

Overwritten partials ``Product/CartForm`` have to add the two hidden fields,
otherwise the cart links only products with a product page or a category with
a show page.

.. index:: Frontend
