<?php


namespace Google\Service\CloudSearch;

class CustomerId extends \Google\Model
{
  
  public $customerId;

  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
}


class_alias(CustomerId::class, 'Google_Service_CloudSearch_CustomerId');
