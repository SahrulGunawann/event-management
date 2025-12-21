<?php


namespace Google\Service\DisplayVideo;

class AdvertiserDataAccessConfig extends \Google\Model
{
  protected $sdfConfigType = AdvertiserSdfConfig::class;
  protected $sdfConfigDataType = '';

  
  public function setSdfConfig(AdvertiserSdfConfig $sdfConfig)
  {
    $this->sdfConfig = $sdfConfig;
  }
  
  public function getSdfConfig()
  {
    return $this->sdfConfig;
  }
}


class_alias(AdvertiserDataAccessConfig::class, 'Google_Service_DisplayVideo_AdvertiserDataAccessConfig');
