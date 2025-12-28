<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PointwiseMetricInstance extends \Google\Model
{
  protected $contentMapInstanceType = GoogleCloudAiplatformV1ContentMap::class;
  protected $contentMapInstanceDataType = '';
  
  public $jsonInstance;

  
  public function setContentMapInstance(GoogleCloudAiplatformV1ContentMap $contentMapInstance)
  {
    $this->contentMapInstance = $contentMapInstance;
  }
  
  public function getContentMapInstance()
  {
    return $this->contentMapInstance;
  }
  
  public function setJsonInstance($jsonInstance)
  {
    $this->jsonInstance = $jsonInstance;
  }
  
  public function getJsonInstance()
  {
    return $this->jsonInstance;
  }
}


class_alias(GoogleCloudAiplatformV1PointwiseMetricInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PointwiseMetricInstance');
