<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1InvokeRequest extends \Google\Model
{
  
  public $deployedModelId;
  protected $httpBodyType = GoogleApiHttpBody::class;
  protected $httpBodyDataType = '';

  
  public function setDeployedModelId($deployedModelId)
  {
    $this->deployedModelId = $deployedModelId;
  }
  
  public function getDeployedModelId()
  {
    return $this->deployedModelId;
  }
  
  public function setHttpBody(GoogleApiHttpBody $httpBody)
  {
    $this->httpBody = $httpBody;
  }
  
  public function getHttpBody()
  {
    return $this->httpBody;
  }
}


class_alias(GoogleCloudAiplatformV1InvokeRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1InvokeRequest');
