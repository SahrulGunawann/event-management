<?php


namespace Google\Service\DeveloperConnect;

class AppHubWorkload extends \Google\Model
{
  
  public $criticality;
  
  public $environment;
  
  public $workload;

  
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
  
  public function setWorkload($workload)
  {
    $this->workload = $workload;
  }
  
  public function getWorkload()
  {
    return $this->workload;
  }
}


class_alias(AppHubWorkload::class, 'Google_Service_DeveloperConnect_AppHubWorkload');
