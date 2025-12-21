<?php


namespace Google\Service\ShoppingContent;

class OrderCustomerLoyaltyInfo extends \Google\Model
{
  
  public $loyaltyNumber;
  
  public $name;

  
  public function setLoyaltyNumber($loyaltyNumber)
  {
    $this->loyaltyNumber = $loyaltyNumber;
  }
  
  public function getLoyaltyNumber()
  {
    return $this->loyaltyNumber;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(OrderCustomerLoyaltyInfo::class, 'Google_Service_ShoppingContent_OrderCustomerLoyaltyInfo');
