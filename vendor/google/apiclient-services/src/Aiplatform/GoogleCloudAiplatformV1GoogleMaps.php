<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GoogleMaps extends \Google\Model
{
  
  public $enableWidget;

  
  public function setEnableWidget($enableWidget)
  {
    $this->enableWidget = $enableWidget;
  }
  
  public function getEnableWidget()
  {
    return $this->enableWidget;
  }
}


class_alias(GoogleCloudAiplatformV1GoogleMaps::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GoogleMaps');
