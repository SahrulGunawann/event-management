<?php


namespace Google\Service\DeveloperConnect;

class AppHubService extends \Google\Model
{
  
  public $apphubService;
  
  public $criticality;
  
  public $environment;

  
  public function setApphubService($apphubService)
  {
    $this->apphubService = $apphubService;
  }
  
  public function getApphubService()
  {
    return $this->apphubService;
  }
  
  public function setCriticality($criticality)
  {
    $this->criticality = $criticality;
  }
  
  public function getCriticality()
  {
    return $this->criticality;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
}


class_alias(AppHubService::class, 'Google_Service_DeveloperConnect_AppHubService');
