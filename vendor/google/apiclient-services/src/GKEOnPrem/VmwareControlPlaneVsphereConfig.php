<?php


namespace Google\Service\GKEOnPrem;

class VmwareControlPlaneVsphereConfig extends \Google\Model
{
  
  public $datastore;
  
  public $storagePolicyName;

  
  public function setDatastore($datastore)
  {
    $this->datastore = $datastore;
  }
  
  public function getDatastore()
  {
    return $this->datastore;
  }
  
  public function setStoragePolicyName($storagePolicyName)
  {
    $this->storagePolicyName = $storagePolicyName;
  }
  
  public function getStoragePolicyName()
  {
    return $this->storagePolicyName;
  }
}


class_alias(VmwareControlPlaneVsphereConfig::class, 'Google_Service_GKEOnPrem_VmwareControlPlaneVsphereConfig');
