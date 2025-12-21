<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployRequest extends \Google\Model
{
  protected $deployConfigType = GoogleCloudAiplatformV1DeployRequestDeployConfig::class;
  protected $deployConfigDataType = '';
  protected $endpointConfigType = GoogleCloudAiplatformV1DeployRequestEndpointConfig::class;
  protected $endpointConfigDataType = '';
  
  public $huggingFaceModelId;
  protected $modelConfigType = GoogleCloudAiplatformV1DeployRequestModelConfig::class;
  protected $modelConfigDataType = '';
  
  public $publisherModelName;

  
  public function setDeployConfig(GoogleCloudAiplatformV1DeployRequestDeployConfig $deployConfig)
  {
    $this->deployConfig = $deployConfig;
  }
  
  public function getDeployConfig()
  {
    return $this->deployConfig;
  }
  
  public function setEndpointConfig(GoogleCloudAiplatformV1DeployRequestEndpointConfig $endpointConfig)
  {
    $this->endpointConfig = $endpointConfig;
  }
  
  public function getEndpointConfig()
  {
    return $this->endpointConfig;
  }
  
  public function setHuggingFaceModelId($huggingFaceModelId)
  {
    $this->huggingFaceModelId = $huggingFaceModelId;
  }
  
  public function getHuggingFaceModelId()
  {
    return $this->huggingFaceModelId;
  }
  
  public function setModelConfig(GoogleCloudAiplatformV1DeployRequestModelConfig $modelConfig)
  {
    $this->modelConfig = $modelConfig;
  }
  
  public function getModelConfig()
  {
    return $this->modelConfig;
  }
  
  public function setPublisherModelName($publisherModelName)
  {
    $this->publisherModelName = $publisherModelName;
  }
  
  public function getPublisherModelName()
  {
    return $this->publisherModelName;
  }
}


class_alias(GoogleCloudAiplatformV1DeployRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployRequest');
