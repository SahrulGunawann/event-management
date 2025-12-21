<?php


namespace Google\Service\AndroidManagement;

class AlwaysOnVpnPackage extends \Google\Model
{
  
  public $lockdownEnabled;
  
  public $packageName;

  
  public function setLockdownEnabled($lockdownEnabled)
  {
    $this->lockdownEnabled = $lockdownEnabled;
  }
  
  public function getLockdownEnabled()
  {
    return $this->lockdownEnabled;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(AlwaysOnVpnPackage::class, 'Google_Service_AndroidManagement_AlwaysOnVpnPackage');
