<?php


namespace Google\Service\CloudLifeSciences;

class Volume extends \Google\Model
{
  protected $existingDiskType = ExistingDisk::class;
  protected $existingDiskDataType = '';
  protected $nfsMountType = NFSMount::class;
  protected $nfsMountDataType = '';
  protected $persistentDiskType = PersistentDisk::class;
  protected $persistentDiskDataType = '';
  
  public $volume;

  
  public function setExistingDisk(ExistingDisk $existingDisk)
  {
    $this->existingDisk = $existingDisk;
  }
  
  public function getExistingDisk()
  {
    return $this->existingDisk;
  }
  
  public function setNfsMount(NFSMount $nfsMount)
  {
    $this->nfsMount = $nfsMount;
  }
  
  public function getNfsMount()
  {
    return $this->nfsMount;
  }
  
  public function setPersistentDisk(PersistentDisk $persistentDisk)
  {
    $this->persistentDisk = $persistentDisk;
  }
  
  public function getPersistentDisk()
  {
    return $this->persistentDisk;
  }
  
  public function setVolume($volume)
  {
    $this->volume = $volume;
  }
  
  public function getVolume()
  {
    return $this->volume;
  }
}


class_alias(Volume::class, 'Google_Service_CloudLifeSciences_Volume');
