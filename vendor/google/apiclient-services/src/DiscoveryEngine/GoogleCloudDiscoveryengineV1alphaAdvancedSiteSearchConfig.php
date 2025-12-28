<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAdvancedSiteSearchConfig extends \Google\Model
{
  
  public $disableAutomaticRefresh;
  
  public $disableInitialIndex;

  
  public function setDisableAutomaticRefresh($disableAutomaticRefresh)
  {
    $this->disableAutomaticRefresh = $disableAutomaticRefresh;
  }
  
  public function getDisableAutomaticRefresh()
  {
    return $this->disableAutomaticRefresh;
  }
  
  public function setDisableInitialIndex($disableInitialIndex)
  {
    $this->disableInitialIndex = $disableInitialIndex;
  }
  
  public function getDisableInitialIndex()
  {
    return $this->disableInitialIndex;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAdvancedSiteSearchConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAdvancedSiteSearchConfig');
