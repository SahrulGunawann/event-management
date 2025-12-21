<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1SearchHashesResponseThreatHash extends \Google\Collection
{
  protected $collection_key = 'threatTypes';
  
  public $expireTime;
  
  public $hash;
  
  public $threatTypes;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setHash($hash)
  {
    $this->hash = $hash;
  }
  
  public function getHash()
  {
    return $this->hash;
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


class_alias(GoogleCloudWebriskV1SearchHashesResponseThreatHash::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1SearchHashesResponseThreatHash');
