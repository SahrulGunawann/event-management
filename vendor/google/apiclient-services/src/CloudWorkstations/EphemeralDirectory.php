<?php


namespace Google\Service\CloudWorkstations;

class EphemeralDirectory extends \Google\Model
{
  protected $gcePdType = GcePersistentDisk::class;
  protected $gcePdDataType = '';
  
  public $mountPath;

  
  public function setGcePd(GcePersistentDisk $gcePd)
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


class_alias(EphemeralDirectory::class, 'Google_Service_CloudWorkstations_EphemeralDirectory');
