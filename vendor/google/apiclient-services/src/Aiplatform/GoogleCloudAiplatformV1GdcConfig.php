<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GdcConfig extends \Google\Model
{
  
  public $zone;

  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(GoogleCloudAiplatformV1GdcConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GdcConfig');
