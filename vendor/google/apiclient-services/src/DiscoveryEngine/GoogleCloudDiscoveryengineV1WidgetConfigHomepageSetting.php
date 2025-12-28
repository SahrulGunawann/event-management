<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigHomepageSetting extends \Google\Collection
{
  protected $collection_key = 'shortcuts';
  protected $shortcutsType = GoogleCloudDiscoveryengineV1WidgetConfigHomepageSettingShortcut::class;
  protected $shortcutsDataType = 'array';

  
  public function setShortcuts($shortcuts)
  {
    $this->shortcuts = $shortcuts;
  }
  
  public function getShortcuts()
  {
    return $this->shortcuts;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigHomepageSetting::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigHomepageSetting');
