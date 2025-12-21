<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaTrainCustomModelRequest extends \Google\Model
{
  protected $errorConfigType = GoogleCloudDiscoveryengineV1betaImportErrorConfig::class;
  protected $errorConfigDataType = '';
  protected $gcsTrainingInputType = GoogleCloudDiscoveryengineV1betaTrainCustomModelRequestGcsTrainingInput::class;
  protected $gcsTrainingInputDataType = '';
  
  public $modelType;

  
  public function setErrorConfig(GoogleCloudDiscoveryengineV1betaImportErrorConfig $errorConfig)
  {
    $this->errorConfig = $errorConfig;
  }
  
  public function getErrorConfig()
  {
    return $this->errorConfig;
  }
  
  public function setGcsTrainingInput(GoogleCloudDiscoveryengineV1betaTrainCustomModelRequestGcsTrainingInput $gcsTrainingInput)
  {
    $this->gcsTrainingInput = $gcsTrainingInput;
  }
  
  public function getGcsTrainingInput()
  {
    return $this->gcsTrainingInput;
  }
  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaTrainCustomModelRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaTrainCustomModelRequest');
