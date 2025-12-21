<?php


namespace Google\Service\Dataproc;

class StreamBlockData extends \Google\Model
{
  
  public $deserialized;
  
  public $diskSize;
  
  public $executorId;
  
  public $hostPort;
  
  public $memSize;
  
  public $name;
  
  public $storageLevel;
  
  public $useDisk;
  
  public $useMemory;

  
  public function setDeserialized($deserialized)
  {
    $this->deserialized = $deserialized;
  }
  
  public function getDeserialized()
  {
    return $this->deserialized;
  }
  
  public function setDiskSize($diskSize)
  {
    $this->diskSize = $diskSize;
  }
  
  public function getDiskSize()
  {
    return $this->diskSize;
  }
  
  public function setExecutorId($executorId)
  {
    $this->executorId = $executorId;
  }
  
  public function getExecutorId()
  {
    return $this->executorId;
  }
  
  public function setHostPort($hostPort)
  {
    $this->hostPort = $hostPort;
  }
  
  public function getHostPort()
  {
    return $this->hostPort;
  }
  
  public function setMemSize($memSize)
  {
    $this->memSize = $memSize;
  }
  
  public function getMemSize()
  {
    return $this->memSize;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStorageLevel($storageLevel)
  {
    $this->storageLevel = $storageLevel;
  }
  
  public function getStorageLevel()
  {
    return $this->storageLevel;
  }
  
  public function setUseDisk($useDisk)
  {
    $this->useDisk = $useDisk;
  }
  
  public function getUseDisk()
  {
    return $this->useDisk;
  }
  
  public function setUseMemory($useMemory)
  {
    $this->useMemory = $useMemory;
  }
  
  public function getUseMemory()
  {
    return $this->useMemory;
  }
}


class_alias(StreamBlockData::class, 'Google_Service_Dataproc_StreamBlockData');
