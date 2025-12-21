<?php


namespace Google\Service\DisplayVideo;

class PartnerAdServerConfig extends \Google\Model
{
  protected $measurementConfigType = MeasurementConfig::class;
  protected $measurementConfigDataType = '';

  
  public function setMeasurementConfig(MeasurementConfig $measurementConfig)
  {
    $this->measurementConfig = $measurementConfig;
  }
  
  public function getMeasurementConfig()
  {
    return $this->measurementConfig;
  }
}


class_alias(PartnerAdServerConfig::class, 'Google_Service_DisplayVideo_PartnerAdServerConfig');
