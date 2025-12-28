<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewOptimizedConfig extends \Google\Model
{
  protected $automaticResourcesType = GoogleCloudAiplatformV1AutomaticResources::class;
  protected $automaticResourcesDataType = '';

  
  public function setAutomaticResources(GoogleCloudAiplatformV1AutomaticResources $automaticResources)
  {
    $this->automaticResources = $automaticResources;
  }
  
  public function getAutomaticResources()
  {
    return $this->automaticResources;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewOptimizedConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewOptimizedConfig');
