<?php


namespace Google\Service\Baremetalsolution;

class AllowedClient extends \Google\Model
{
  
  public const MOUNT_PERMISSIONS_MOUNT_PERMISSIONS_UNSPECIFIED = 'MOUNT_PERMISSIONS_UNSPECIFIED';
  
  public const MOUNT_PERMISSIONS_READ = 'READ';
  
  public const MOUNT_PERMISSIONS_READ_WRITE = 'READ_WRITE';
  
  public $allowDev;
  
  public $allowSuid;
  
  public $allowedClientsCidr;
  
  public $mountPermissions;
  
  public $network;
  
  public $nfsPath;
  
  public $noRootSquash;
  
  public $shareIp;

  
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
  
  public function setAllowedClientsCidr($allowedClientsCidr)
  {
    $this->allowedClientsCidr = $allowedClientsCidr;
  }
  
  public function getAllowedClientsCidr()
  {
    return $this->allowedClientsCidr;
  }
  
  public function setMountPermissions($mountPermissions)
  {
    $this->mountPermissions = $mountPermissions;
  }
  
  public function getMountPermissions()
  {
    return $this->mountPermissions;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNfsPath($nfsPath)
  {
    $this->nfsPath = $nfsPath;
  }
  
  public function getNfsPath()
  {
    return $this->nfsPath;
  }
  
  public function setNoRootSquash($noRootSquash)
  {
    $this->noRootSquash = $noRootSquash;
  }
  
  public function getNoRootSquash()
  {
    return $this->noRootSquash;
  }
  
  public function setShareIp($shareIp)
  {
    $this->shareIp = $shareIp;
  }
  
  public function getShareIp()
  {
    return $this->shareIp;
  }
}


class_alias(AllowedClient::class, 'Google_Service_Baremetalsolution_AllowedClient');
