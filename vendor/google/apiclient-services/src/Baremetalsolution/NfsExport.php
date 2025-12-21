<?php


namespace Google\Service\Baremetalsolution;

class NfsExport extends \Google\Model
{
  
  public const PERMISSIONS_PERMISSIONS_UNSPECIFIED = 'PERMISSIONS_UNSPECIFIED';
  
  public const PERMISSIONS_READ_ONLY = 'READ_ONLY';
  
  public const PERMISSIONS_READ_WRITE = 'READ_WRITE';
  
  public $allowDev;
  
  public $allowSuid;
  
  public $cidr;
  
  public $machineId;
  
  public $networkId;
  
  public $noRootSquash;
  
  public $permissions;

  
  public function setAllowDev($allowDev)
  {
    $this->allowDev = $allowDev;
  }
  
  public function getAllowDev()
  {
    return $this->allowDev;
  }
  
  public function setAllowSuid($allowSuid)
  {
    $this->allowSuid = $allowSuid;
  }
  
  public function getAllowSuid()
  {
    return $this->allowSuid;
  }
  
  public function setCidr($cidr)
  {
    $this->cidr = $cidr;
  }
  
  public function getCidr()
  {
    return $this->cidr;
  }
  
  public function setMachineId($machineId)
  {
    $this->machineId = $machineId;
  }
  
  public function getMachineId()
  {
    return $this->machineId;
  }
  
  public function setNetworkId($networkId)
  {
    $this->networkId = $networkId;
  }
  
  public function getNetworkId()
  {
    return $this->networkId;
  }
  
  public function setNoRootSquash($noRootSquash)
  {
    $this->noRootSquash = $noRootSquash;
  }
  
  public function getNoRootSquash()
  {
    return $this->noRootSquash;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(NfsExport::class, 'Google_Service_Baremetalsolution_NfsExport');
