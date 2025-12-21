<?php


namespace Google\Service\ShoppingContent;

class Customer extends \Google\Model
{
  
  public $emailAddress;
  protected $loyaltyDataType = CustomerLoyaltyData::class;
  protected $loyaltyDataDataType = '';

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setLoyaltyData(CustomerLoyaltyData $loyaltyData)
  {
    $this->loyaltyData = $loyaltyData;
  }
  
  public function getLoyaltyData()
  {
    return $this->loyaltyData;
  }
}


class_alias(Customer::class, 'Google_Service_ShoppingContent_Customer');
