<?php


namespace Google\Service\GKEOnPrem;

class VmwareStorageConfig extends \Google\Model
{
  
  public $vsphereCsiDisabled;

  
  public function setVsphereCsiDisabled($vsphereCsiDisabled)
  {
    $this->vsphereCsiDisabled = $vsphereCsiDisabled;
  }
  
  public function getVsphereCsiDisabled()
  {
    return $this->vsphereCsiDisabled;
  }
}


class_alias(VmwareStorageConfig::class, 'Google_Service_GKEOnPrem_VmwareStorageConfig');
