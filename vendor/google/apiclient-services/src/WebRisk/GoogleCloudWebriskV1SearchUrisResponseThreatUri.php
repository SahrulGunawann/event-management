<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1SearchUrisResponseThreatUri extends \Google\Collection
{
  protected $collection_key = 'threatTypes';
  
  public $expireTime;
  
  public $threatTypes;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setThreatTypes($threatTypes)
  {
    $this->threatTypes = $threatTypes;
  }
  
  public function getThreatTypes()
  {
    return $this->threatTypes;
  }
}


class_alias(GoogleCloudWebriskV1SearchUrisResponseThreatUri::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1SearchUrisResponseThreatUri');
