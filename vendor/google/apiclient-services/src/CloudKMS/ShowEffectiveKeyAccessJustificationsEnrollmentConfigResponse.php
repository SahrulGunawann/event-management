<?php


namespace Google\Service\CloudKMS;

class ShowEffectiveKeyAccessJustificationsEnrollmentConfigResponse extends \Google\Model
{
  protected $externalConfigType = KeyAccessJustificationsEnrollmentConfig::class;
  protected $externalConfigDataType = '';
  protected $hardwareConfigType = KeyAccessJustificationsEnrollmentConfig::class;
  protected $hardwareConfigDataType = '';
  protected $softwareConfigType = KeyAccessJustificationsEnrollmentConfig::class;
  protected $softwareConfigDataType = '';

  
  public function setExternalConfig(KeyAccessJustificationsEnrollmentConfig $externalConfig)
  {
    $this->externalConfig = $externalConfig;
  }
  
  public function getExternalConfig()
  {
    return $this->externalConfig;
  }
  
  public function setHardwareConfig(KeyAccessJustificationsEnrollmentConfig $hardwareConfig)
  {
    $this->hardwareConfig = $hardwareConfig;
  }
  
  public function getHardwareConfig()
  {
    return $this->hardwareConfig;
  }
  
  public function setSoftwareConfig(KeyAccessJustificationsEnrollmentConfig $softwareConfig)
  {
    $this->softwareConfig = $softwareConfig;
  }
  
  public function getSoftwareConfig()
  {
    return $this->softwareConfig;
  }
}


class_alias(ShowEffectiveKeyAccessJustificationsEnrollmentConfigResponse::class, 'Google_Service_CloudKMS_ShowEffectiveKeyAccessJustificationsEnrollmentConfigResponse');
