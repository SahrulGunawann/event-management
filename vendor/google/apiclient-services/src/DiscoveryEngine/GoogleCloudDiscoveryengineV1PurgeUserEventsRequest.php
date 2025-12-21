<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1PurgeUserEventsRequest extends \Google\Model
{
  
  public $filter;
  
  public $force;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
}


class_alias(GoogleCloudDiscoveryengineV1PurgeUserEventsRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1PurgeUserEventsRequest');
