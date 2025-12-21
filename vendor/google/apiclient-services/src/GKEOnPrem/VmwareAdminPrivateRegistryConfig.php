<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminPrivateRegistryConfig extends \Google\Model
{
  
  public $address;
  
  public $caCert;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setCaCert($caCert)
  {
    $this->caCert = $caCert;
  }
  
  public function getCaCert()
  {
    return $this->caCert;
  }
}


class_alias(VmwareAdminPrivateRegistryConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminPrivateRegistryConfig');
