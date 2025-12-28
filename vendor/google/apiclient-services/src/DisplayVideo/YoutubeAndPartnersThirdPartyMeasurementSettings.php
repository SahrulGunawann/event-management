<?php


namespace Google\Service\DisplayVideo;

class YoutubeAndPartnersThirdPartyMeasurementSettings extends \Google\Collection
{
  protected $collection_key = 'viewabilityVendorConfigs';
  protected $brandLiftVendorConfigsType = ThirdPartyVendorConfig::class;
  protected $brandLiftVendorConfigsDataType = 'array';
  protected $brandSafetyVendorConfigsType = ThirdPartyVendorConfig::class;
  protected $brandSafetyVendorConfigsDataType = 'array';
  protected $reachVendorConfigsType = ThirdPartyVendorConfig::class;
  protected $reachVendorConfigsDataType = 'array';
  protected $viewabilityVendorConfigsType = ThirdPartyVendorConfig::class;
  protected $viewabilityVendorConfigsDataType = 'array';

  
  public function setBrandLiftVendorConfigs($brandLiftVendorConfigs)
  {
    $this->brandLiftVendorConfigs = $brandLiftVendorConfigs;
  }
  
  public function getBrandLiftVendorConfigs()
  {
    return $this->brandLiftVendorConfigs;
  }
  
  public function setBrandSafetyVendorConfigs($brandSafetyVendorConfigs)
  {
    $this->brandSafetyVendorConfigs = $brandSafetyVendorConfigs;
  }
  
  public function getBrandSafetyVendorConfigs()
  {
    return $this->brandSafetyVendorConfigs;
  }
  
  public function setReachVendorConfigs($reachVendorConfigs)
  {
    $this->reachVendorConfigs = $reachVendorConfigs;
  }
  
  public function getReachVendorConfigs()
  {
    return $this->reachVendorConfigs;
  }
  
  public function setViewabilityVendorConfigs($viewabilityVendorConfigs)
  {
    $this->viewabilityVendorConfigs = $viewabilityVendorConfigs;
  }
  
  public function getViewabilityVendorConfigs()
  {
    return $this->viewabilityVendorConfigs;
  }
}


class_alias(YoutubeAndPartnersThirdPartyMeasurementSettings::class, 'Google_Service_DisplayVideo_YoutubeAndPartnersThirdPartyMeasurementSettings');
