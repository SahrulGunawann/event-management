<?php


namespace Google\Service\ServiceNetworking;

class CloudSQLConfig extends \Google\Model
{
  
  public $service;
  
  public $umbrellaNetwork;
  
  public $umbrellaProject;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setUmbrellaNetwork($umbrellaNetwork)
  {
    $this->umbrellaNetwork = $umbrellaNetwork;
  }
  
  public function getUmbrellaNetwork()
  {
    return $this->umbrellaNetwork;
  }
  
  public function setUmbrellaProject($umbrellaProject)
  {
    $this->umbrellaProject = $umbrellaProject;
  }
  
  public function getUmbrellaProject()
  {
    return $this->umbrellaProject;
  }
}


class_alias(CloudSQLConfig::class, 'Google_Service_ServiceNetworking_CloudSQLConfig');
