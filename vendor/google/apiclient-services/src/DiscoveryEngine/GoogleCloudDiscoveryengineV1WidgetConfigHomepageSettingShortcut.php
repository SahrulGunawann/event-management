<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigHomepageSettingShortcut extends \Google\Model
{
  
  public $destinationUri;
  protected $iconType = GoogleCloudDiscoveryengineV1WidgetConfigImage::class;
  protected $iconDataType = '';
  
  public $title;

  
  public function setDestinationUri($destinationUri)
  {
    $this->destinationUri = $destinationUri;
  }
  
  public function getDestinationUri()
  {
    return $this->destinationUri;
  }
  
  public function setIcon(GoogleCloudDiscoveryengineV1WidgetConfigImage $icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigHomepageSettingShortcut::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigHomepageSettingShortcut');
