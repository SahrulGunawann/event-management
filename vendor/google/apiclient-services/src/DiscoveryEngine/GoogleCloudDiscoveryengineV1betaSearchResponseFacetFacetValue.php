<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseFacetFacetValue extends \Google\Model
{
  
  public $count;
  protected $intervalType = GoogleCloudDiscoveryengineV1betaInterval::class;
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
  
  public function setInterval(GoogleCloudDiscoveryengineV1betaInterval $interval)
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


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseFacetFacetValue::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseFacetFacetValue');
