<?php


namespace Google\Service\CloudWorkstations;

class PersistentDirectory extends \Google\Model
{
  protected $gceHdType = GceHyperdiskBalancedHighAvailability::class;
  protected $gceHdDataType = '';
  protected $gcePdType = GceRegionalPersistentDisk::class;
  protected $gcePdDataType = '';
  
  public $mountPath;

  
  public function setGceHd(GceHyperdiskBalancedHighAvailability $gceHd)
  {
    $this->gceHd = $gceHd;
  }
  
  public function getGceHd()
  {
    return $this->gceHd;
  }
  
  public function setGcePd(GceRegionalPersistentDisk $gcePd)
  {
    $this->gcePd = $gcePd;
  }
  
  public function getGcePd()
  {
    return $this->gcePd;
  }
  
  public function setMountPath($mountPath)
  {
    $this->mountPath = $mountPath;
  }
  
  public function getMountPath()
  {
    return $this->mountPath;
  }
}


class_alias(PersistentDirectory::class, 'Google_Service_CloudWorkstations_PersistentDirectory');
