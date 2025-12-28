<?php


namespace Google\Service\TrafficDirectorService;

class StaticListener extends \Google\Model
{
  
  public $lastUpdated;
  
  public $listener;

  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
  
  public function setListener($listener)
  {
    $this->listener = $listener;
  }
  
  public function getListener()
  {
    return $this->listener;
  }
}


class_alias(StaticListener::class, 'Google_Service_TrafficDirectorService_StaticListener');
