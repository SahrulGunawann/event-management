<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployRequestModelConfig extends \Google\Model
{
  
  public $acceptEula;
  protected $containerSpecType = GoogleCloudAiplatformV1ModelContainerSpec::class;
  protected $containerSpecDataType = '';
  
  public $huggingFaceAccessToken;
  
  public $huggingFaceCacheEnabled;
  
  public $modelDisplayName;
  
  public $modelUserId;

  
  public function setAcceptEula($acceptEula)
  {
    $this->acceptEula = $acceptEula;
  }
  
  public function getAcceptEula()
  {
    return $this->acceptEula;
  }
  
  public function setContainerSpec(GoogleCloudAiplatformV1ModelContainerSpec $containerSpec)
  {
    $this->containerSpec = $containerSpec;
  }
  
  public function getContainerSpec()
  {
    return $this->containerSpec;
  }
  
  public function setHuggingFaceAccessToken($huggingFaceAccessToken)
  {
    $this->huggingFaceAccessToken = $huggingFaceAccessToken;
  }
  
  public function getHuggingFaceAccessToken()
  {
    return $this->huggingFaceAccessToken;
  }
  
  public function setHuggingFaceCacheEnabled($huggingFaceCacheEnabled)
  {
    $this->huggingFaceCacheEnabled = $huggingFaceCacheEnabled;
  }
  
  public function getHuggingFaceCacheEnabled()
  {
    return $this->huggingFaceCacheEnabled;
  }
  
  public function setModelDisplayName($modelDisplayName)
  {
    $this->modelDisplayName = $modelDisplayName;
  }
  
  public function getModelDisplayName()
  {
    return $this->modelDisplayName;
  }
  
  public function setModelUserId($modelUserId)
  {
    $this->modelUserId = $modelUserId;
  }
  
  public function getModelUserId()
  {
    return $this->modelUserId;
  }
}


class_alias(GoogleCloudAiplatformV1DeployRequestModelConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployRequestModelConfig');
