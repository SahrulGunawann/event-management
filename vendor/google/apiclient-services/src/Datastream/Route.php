<?php


namespace Google\Service\Datastream;

class Route extends \Google\Model
{
  
  public $createTime;
  
  public $destinationAddress;
  
  public $destinationPort;
  
  public $displayName;
  
  public $labels;
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDestinationAddress($destinationAddress)
  {
    $this->destinationAddress = $destinationAddress;
  }
  
  public function getDestinationAddress()
  {
    return $this->destinationAddress;
  }
  
  public function setDestinationPort($destinationPort)
  {
    $this->destinationPort = $destinationPort;
  }
  
  public function getDestinationPort()
  {
    return $this->destinationPort;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Route::class, 'Google_Service_Datastream_Route');
