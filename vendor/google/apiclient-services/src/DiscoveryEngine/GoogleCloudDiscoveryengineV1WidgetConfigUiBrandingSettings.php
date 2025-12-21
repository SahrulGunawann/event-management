<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigUiBrandingSettings extends \Google\Model
{
  protected $logoType = GoogleCloudDiscoveryengineV1WidgetConfigImage::class;
  protected $logoDataType = '';

  
  public function setLogo(GoogleCloudDiscoveryengineV1WidgetConfigImage $logo)
  {
    $this->logo = $logo;
  }
  
  public function getLogo()
  {
    return $this->logo;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigUiBrandingSettings::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigUiBrandingSettings');
