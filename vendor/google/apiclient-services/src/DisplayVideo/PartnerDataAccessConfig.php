<?php


namespace Google\Service\DisplayVideo;

class PartnerDataAccessConfig extends \Google\Model
{
  protected $sdfConfigType = SdfConfig::class;
  protected $sdfConfigDataType = '';

  
  public function setSdfConfig(SdfConfig $sdfConfig)
  {
    $this->sdfConfig = $sdfConfig;
  }
  
  public function getSdfConfig()
  {
    return $this->sdfConfig;
  }
}


class_alias(PartnerDataAccessConfig::class, 'Google_Service_DisplayVideo_PartnerDataAccessConfig');
