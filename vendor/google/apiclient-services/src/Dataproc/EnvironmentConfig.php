<?php


namespace Google\Service\Dataproc;

class EnvironmentConfig extends \Google\Model
{
  protected $executionConfigType = ExecutionConfig::class;
  protected $executionConfigDataType = '';
  protected $peripheralsConfigType = PeripheralsConfig::class;
  protected $peripheralsConfigDataType = '';

  
  public function setExecutionConfig(ExecutionConfig $executionConfig)
  {
    $this->executionConfig = $executionConfig;
  }
  
  public function getExecutionConfig()
  {
    return $this->executionConfig;
  }
  
  public function setPeripheralsConfig(PeripheralsConfig $peripheralsConfig)
  {
    $this->peripheralsConfig = $peripheralsConfig;
  }
  
  public function getPeripheralsConfig()
  {
    return $this->peripheralsConfig;
  }
}


class_alias(EnvironmentConfig::class, 'Google_Service_Dataproc_EnvironmentConfig');
