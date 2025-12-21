<?php


namespace Google\Service\ShoppingContent;

class AccountShippingImprovements extends \Google\Model
{
  
  public $allowShippingImprovements;

  
  public function setAllowShippingImprovements($allowShippingImprovements)
  {
    $this->allowShippingImprovements = $allowShippingImprovements;
  }
  
  public function getAllowShippingImprovements()
  {
    return $this->allowShippingImprovements;
  }
}


class_alias(AccountShippingImprovements::class, 'Google_Service_ShoppingContent_AccountShippingImprovements');
