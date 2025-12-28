<?php


namespace Google\Service\Dataproc;

class DiskConfig extends \Google\Model
{
  
  public $bootDiskProvisionedIops;
  
  public $bootDiskProvisionedThroughput;
  
  public $bootDiskSizeGb;
  
  public $bootDiskType;
  
  public $localSsdInterface;
  
  public $numLocalSsds;

  
  public function setBootDiskProvisionedIops($bootDiskProvisionedIops)
  {
    $this->bootDiskProvisionedIops = $bootDiskProvisionedIops;
  }
  
  public function getBootDiskProvisionedIops()
  {
    return $this->bootDiskProvisionedIops;
  }
  
  public function setBootDiskProvisionedThroughput($bootDiskProvisionedThroughput)
  {
    $this->bootDiskProvisionedThroughput = $bootDiskProvisionedThroughput;
  }
  
  public function getBootDiskProvisionedThroughput()
  {
    return $this->bootDiskProvisionedThroughput;
  }
  
  public function setBootDiskSizeGb($bootDiskSizeGb)
  {
    $this->bootDiskSizeGb = $bootDiskSizeGb;
  }
  
  public function getBootDiskSizeGb()
  {
    return $this->bootDiskSizeGb;
  }
  
  public function setBootDiskType($bootDiskType)
  {
    $this->bootDiskType = $bootDiskType;
  }
  
  public function getBootDiskType()
  {
    return $this->bootDiskType;
  }
  
  public function setLocalSsdInterface($localSsdInterface)
  {
    $this->localSsdInterface = $localSsdInterface;
  }
  
  public function getLocalSsdInterface()
  {
    return $this->localSsdInterface;
  }
  
  public function setNumLocalSsds($numLocalSsds)
  {
    $this->numLocalSsds = $numLocalSsds;
  }
  
  public function getNumLocalSsds()
  {
    return $this->numLocalSsds;
  }
}


class_alias(DiskConfig::class, 'Google_Service_Dataproc_DiskConfig');
