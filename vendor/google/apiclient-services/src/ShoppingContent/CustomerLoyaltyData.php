<?php


namespace Google\Service\ShoppingContent;

class CustomerLoyaltyData extends \Google\Model
{
  
  public $loyaltyTier;

  
  public function setLoyaltyTier($loyaltyTier)
  {
    $this->loyaltyTier = $loyaltyTier;
  }
  
  public function getLoyaltyTier()
  {
    return $this->loyaltyTier;
  }
}


class_alias(CustomerLoyaltyData::class, 'Google_Service_ShoppingContent_CustomerLoyaltyData');
