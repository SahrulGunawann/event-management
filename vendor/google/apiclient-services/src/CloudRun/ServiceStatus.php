<?php


namespace Google\Service\CloudRun;

class ServiceStatus extends \Google\Collection
{
  protected $collection_key = 'traffic';
  protected $addressType = Addressable::class;
  protected $addressDataType = '';
  protected $conditionsType = GoogleCloudRunV1Condition::class;
  protected $conditionsDataType = 'array';
  
  public $latestCreatedRevisionName;
  
  public $latestReadyRevisionName;
  
  public $observedGeneration;
  protected $trafficType = TrafficTarget::class;
  protected $trafficDataType = 'array';
  
  public $url;

  
  public function setAddress(Addressable $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setLatestCreatedRevisionName($latestCreatedRevisionName)
  {
    $this->latestCreatedRevisionName = $latestCreatedRevisionName;
  }
  
  public function getLatestCreatedRevisionName()
  {
    return $this->latestCreatedRevisionName;
  }
  
  public function setLatestReadyRevisionName($latestReadyRevisionName)
  {
    $this->latestReadyRevisionName = $latestReadyRevisionName;
  }
  
  public function getLatestReadyRevisionName()
  {
    return $this->latestReadyRevisionName;
  }
  
  public function setObservedGeneration($observedGeneration)
  {
    $this->observedGeneration = $observedGeneration;
  }
  
  public function getObservedGeneration()
  {
    return $this->observedGeneration;
  }
  
  public function setTraffic($traffic)
  {
    $this->traffic = $traffic;
  }
  
  public function getTraffic()
  {
    return $this->traffic;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ServiceStatus::class, 'Google_Service_CloudRun_ServiceStatus');
