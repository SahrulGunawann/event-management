<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchResponseFacetFacetValue extends \Google\Model
{
  
  public $count;
  protected $intervalType = GoogleCloudDiscoveryengineV1Interval::class;
  protected $intervalDataType = '';
  
  public $value;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setInterval(GoogleCloudDiscoveryengineV1Interval $interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchResponseFacetFacetValue::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchResponseFacetFacetValue');
