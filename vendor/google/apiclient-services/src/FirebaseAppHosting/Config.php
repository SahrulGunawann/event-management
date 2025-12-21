<?php


namespace Google\Service\FirebaseAppHosting;

class Config extends \Google\Collection
{
  protected $collection_key = 'env';
  protected $envType = EnvironmentVariable::class;
  protected $envDataType = 'array';
  protected $runConfigType = RunConfig::class;
  protected $runConfigDataType = '';

  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setRunConfig(RunConfig $runConfig)
  {
    $this->runConfig = $runConfig;
  }
  
  public function getRunConfig()
  {
    return $this->runConfig;
  }
}


class_alias(Config::class, 'Google_Service_FirebaseAppHosting_Config');
