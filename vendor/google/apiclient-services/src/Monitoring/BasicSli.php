<?php


namespace Google\Service\Monitoring;

class BasicSli extends \Google\Collection
{
  protected $collection_key = 'version';
  protected $availabilityType = AvailabilityCriteria::class;
  protected $availabilityDataType = '';
  protected $latencyType = LatencyCriteria::class;
  protected $latencyDataType = '';
  
  public $location;
  
  public $method;
  
  public $version;

  
  public function setAvailability(AvailabilityCriteria $availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setLatency(LatencyCriteria $latency)
  {
    $this->latency = $latency;
  }
  
  public function getLatency()
  {
    return $this->latency;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(BasicSli::class, 'Google_Service_Monitoring_BasicSli');
