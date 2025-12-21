<?php


namespace Google\Service\CloudScheduler;

class AppEngineRouting extends \Google\Model
{
  
  public $host;
  
  public $instance;
  
  public $service;
  
  public $version;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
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


class_alias(AppEngineRouting::class, 'Google_Service_CloudScheduler_AppEngineRouting');
