<?php


namespace Google\Service\Networkconnectivity;

class MulticloudDataTransferConfig extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $destinationsActiveCount;
  
  public $destinationsCount;
  
  public $etag;
  
  public $labels;
  
  public $name;
  protected $servicesType = StateTimeline::class;
  protected $servicesDataType = 'map';
  
  public $uid;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestinationsActiveCount($destinationsActiveCount)
  {
    $this->destinationsActiveCount = $destinationsActiveCount;
  }
  
  public function getDestinationsActiveCount()
  {
    return $this->destinationsActiveCount;
  }
  
  public function setDestinationsCount($destinationsCount)
  {
    $this->destinationsCount = $destinationsCount;
  }
  
  public function getDestinationsCount()
  {
    return $this->destinationsCount;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(MulticloudDataTransferConfig::class, 'Google_Service_Networkconnectivity_MulticloudDataTransferConfig');
