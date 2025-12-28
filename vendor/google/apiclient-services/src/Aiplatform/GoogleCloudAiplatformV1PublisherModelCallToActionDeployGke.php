<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelCallToActionDeployGke extends \Google\Collection
{
  protected $collection_key = 'gkeYamlConfigs';
  
  public $gkeYamlConfigs;

  
  public function setGkeYamlConfigs($gkeYamlConfigs)
  {
    $this->gkeYamlConfigs = $gkeYamlConfigs;
  }
  
  public function getGkeYamlConfigs()
  {
    return $this->gkeYamlConfigs;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelCallToActionDeployGke::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelCallToActionDeployGke');
