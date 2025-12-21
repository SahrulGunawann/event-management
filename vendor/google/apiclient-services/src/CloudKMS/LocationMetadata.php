<?php


namespace Google\Service\CloudKMS;

class LocationMetadata extends \Google\Model
{
  
  public $ekmAvailable;
  
  public $hsmAvailable;
  
  public $hsmSingleTenantAvailable;

  
  public function setEkmAvailable($ekmAvailable)
  {
    $this->ekmAvailable = $ekmAvailable;
  }
  
  public function getEkmAvailable()
  {
    return $this->ekmAvailable;
  }
  
  public function setHsmAvailable($hsmAvailable)
  {
    $this->hsmAvailable = $hsmAvailable;
  }
  
  public function getHsmAvailable()
  {
    return $this->hsmAvailable;
  }
  
  public function setHsmSingleTenantAvailable($hsmSingleTenantAvailable)
  {
    $this->hsmSingleTenantAvailable = $hsmSingleTenantAvailable;
  }
  
  public function getHsmSingleTenantAvailable()
  {
    return $this->hsmSingleTenantAvailable;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_CloudKMS_LocationMetadata');
