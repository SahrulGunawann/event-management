<?php


namespace Google\Service\ShoppingContent;

class UrlSettings extends \Google\Model
{
  
  public $cartUriTemplate;
  
  public $checkoutUriTemplate;

  
  public function setCartUriTemplate($cartUriTemplate)
  {
    $this->cartUriTemplate = $cartUriTemplate;
  }
  
  public function getCartUriTemplate()
  {
    return $this->cartUriTemplate;
  }
  
  public function setCheckoutUriTemplate($checkoutUriTemplate)
  {
    $this->checkoutUriTemplate = $checkoutUriTemplate;
  }
  
  public function getCheckoutUriTemplate()
  {
    return $this->checkoutUriTemplate;
  }
}


class_alias(UrlSettings::class, 'Google_Service_ShoppingContent_UrlSettings');
