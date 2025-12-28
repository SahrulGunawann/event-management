<?php


namespace Google\Service\DisplayVideo;

class AdvertiserAdServerConfig extends \Google\Model
{
  protected $cmHybridConfigType = CmHybridConfig::class;
  protected $cmHybridConfigDataType = '';
  protected $thirdPartyOnlyConfigType = ThirdPartyOnlyConfig::class;
  protected $thirdPartyOnlyConfigDataType = '';

  
  public function setCmHybridConfig(CmHybridConfig $cmHybridConfig)
  {
    $this->cmHybridConfig = $cmHybridConfig;
  }
  
  public function getCmHybridConfig()
  {
    return $this->cmHybridConfig;
  }
  
  public function setThirdPartyOnlyConfig(ThirdPartyOnlyConfig $thirdPartyOnlyConfig)
  {
    $this->thirdPartyOnlyConfig = $thirdPartyOnlyConfig;
  }
  
  public function getThirdPartyOnlyConfig()
  {
    return $this->thirdPartyOnlyConfig;
  }
}


class_alias(AdvertiserAdServerConfig::class, 'Google_Service_DisplayVideo_AdvertiserAdServerConfig');
