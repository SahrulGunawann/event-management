<?php


namespace Google\Service\Container;

class BootDisk extends \Google\Model
{
  
  public $diskType;
  
  public $provisionedIops;
  
  public $provisionedThroughput;
  
  public $sizeGb;

  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setProvisionedIops($provisionedIops)
  {
    $this->provisionedIops = $provisionedIops;
  }
  
  public function getProvisionedIops()
  {
    return $this->provisionedIops;
  }
  
  public function setProvisionedThroughput($provisionedThroughput)
  {
    $this->provisionedThroughput = $provisionedThroughput;
  }
  
  public function getProvisionedThroughput()
  {
    return $this->provisionedThroughput;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
}


class_alias(BootDisk::class, 'Google_Service_Container_BootDisk');
