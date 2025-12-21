<?php


namespace Google\Service\Networkconnectivity;

class Destination extends \Google\Collection
{
  protected $collection_key = 'endpoints';
  
  public $createTime;
  
  public $description;
  protected $endpointsType = DestinationEndpoint::class;
  protected $endpointsDataType = 'array';
  
  public $etag;
  
  public $ipPrefix;
  
  public $labels;
  
  public $name;
  protected $stateTimelineType = StateTimeline::class;
  protected $stateTimelineDataType = '';
  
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
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setIpPrefix($ipPrefix)
  {
    $this->ipPrefix = $ipPrefix;
  }
  
  public function getIpPrefix()
  {
    return $this->ipPrefix;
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
  
  public function setStateTimeline(StateTimeline $stateTimeline)
  {
    $this->stateTimeline = $stateTimeline;
  }
  
  public function getStateTimeline()
  {
    return $this->stateTimeline;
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


class_alias(Destination::class, 'Google_Service_Networkconnectivity_Destination');
