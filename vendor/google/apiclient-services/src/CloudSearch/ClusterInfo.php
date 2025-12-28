<?php


namespace Google\Service\CloudSearch;

class ClusterInfo extends \Google\Collection
{
  protected $collection_key = 'clusterId';
  
  public $clusterId;
  
  public $throttled;

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setThrottled($throttled)
  {
    $this->throttled = $throttled;
  }
  
  public function getThrottled()
  {
    return $this->throttled;
  }
}


class_alias(ClusterInfo::class, 'Google_Service_CloudSearch_ClusterInfo');
