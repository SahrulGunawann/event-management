<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1VertexAiSearchConfig extends \Google\Model
{
  
  public $servingConfig;

  
  public function setServingConfig($servingConfig)
  {
    $this->servingConfig = $servingConfig;
  }
  
  public function getServingConfig()
  {
    return $this->servingConfig;
  }
}


class_alias(GoogleCloudAiplatformV1VertexAiSearchConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1VertexAiSearchConfig');
