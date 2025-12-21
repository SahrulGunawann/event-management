<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteCustomerId extends \Google\Model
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


class_alias(AppsDynamiteCustomerId::class, 'Google_Service_CloudSearch_AppsDynamiteCustomerId');
