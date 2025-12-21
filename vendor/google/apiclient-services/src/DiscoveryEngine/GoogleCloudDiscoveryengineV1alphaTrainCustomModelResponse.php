<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaTrainCustomModelResponse extends \Google\Collection
{
  protected $collection_key = 'errorSamples';
  protected $errorConfigType = GoogleCloudDiscoveryengineV1alphaImportErrorConfig::class;
  protected $errorConfigDataType = '';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  
  public $metrics;
  
  public $modelName;
  
  public $modelStatus;

  
  public function setErrorConfig(GoogleCloudDiscoveryengineV1alphaImportErrorConfig $errorConfig)
  {
    $this->errorConfig = $errorConfig;
  }
  
  public function getErrorConfig()
  {
    return $this->errorConfig;
  }
  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setModelName($modelName)
  {
    $this->modelName = $modelName;
  }
  
  public function getModelName()
  {
    return $this->modelName;
  }
  
  public function setModelStatus($modelStatus)
  {
    $this->modelStatus = $modelStatus;
  }
  
  public function getModelStatus()
  {
    return $this->modelStatus;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaTrainCustomModelResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaTrainCustomModelResponse');
