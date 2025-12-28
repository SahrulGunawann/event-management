<?php


namespace Google\Service\Compute;

class InterconnectCircuitInfo extends \Google\Model
{
  
  public $customerDemarcId;
  
  public $googleCircuitId;
  
  public $googleDemarcId;

  
  public function setCustomerDemarcId($customerDemarcId)
  {
    $this->customerDemarcId = $customerDemarcId;
  }
  
  public function getCustomerDemarcId()
  {
    return $this->customerDemarcId;
  }
  
  public function setGoogleCircuitId($googleCircuitId)
  {
    $this->googleCircuitId = $googleCircuitId;
  }
  
  public function getGoogleCircuitId()
  {
    return $this->googleCircuitId;
  }
  
  public function setGoogleDemarcId($googleDemarcId)
  {
    $this->googleDemarcId = $googleDemarcId;
  }
  
  public function getGoogleDemarcId()
  {
    return $this->googleDemarcId;
  }
}


class_alias(InterconnectCircuitInfo::class, 'Google_Service_Compute_InterconnectCircuitInfo');
