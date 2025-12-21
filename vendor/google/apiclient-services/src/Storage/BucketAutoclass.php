<?php


namespace Google\Service\Storage;

class BucketAutoclass extends \Google\Model
{
  
  public $enabled;
  
  public $terminalStorageClass;
  
  public $terminalStorageClassUpdateTime;
  
  public $toggleTime;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setTerminalStorageClass($terminalStorageClass)
  {
    $this->terminalStorageClass = $terminalStorageClass;
  }
  
  public function getTerminalStorageClass()
  {
    return $this->terminalStorageClass;
  }
  
  public function setTerminalStorageClassUpdateTime($terminalStorageClassUpdateTime)
  {
    $this->terminalStorageClassUpdateTime = $terminalStorageClassUpdateTime;
  }
  
  public function getTerminalStorageClassUpdateTime()
  {
    return $this->terminalStorageClassUpdateTime;
  }
  
  public function setToggleTime($toggleTime)
  {
    $this->toggleTime = $toggleTime;
  }
  
  public function getToggleTime()
  {
    return $this->toggleTime;
  }
}


class_alias(BucketAutoclass::class, 'Google_Service_Storage_BucketAutoclass');
