<?php


namespace Google\Service\DisplayVideo;

class AdvertiserSdfConfig extends \Google\Model
{
  
  public $overridePartnerSdfConfig;
  protected $sdfConfigType = SdfConfig::class;
  protected $sdfConfigDataType = '';

  
  public function setOverridePartnerSdfConfig($overridePartnerSdfConfig)
  {
    $this->overridePartnerSdfConfig = $overridePartnerSdfConfig;
  }
  
  public function getOverridePartnerSdfConfig()
  {
    return $this->overridePartnerSdfConfig;
  }
  
  public function setSdfConfig(SdfConfig $sdfConfig)
  {
    $this->sdfConfig = $sdfConfig;
  }
  
  public function getSdfConfig()
  {
    return $this->sdfConfig;
  }
}


class_alias(AdvertiserSdfConfig::class, 'Google_Service_DisplayVideo_AdvertiserSdfConfig');
