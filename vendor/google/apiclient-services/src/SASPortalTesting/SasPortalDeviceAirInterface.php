<?php


namespace Google\Service\SASPortalTesting;

class SasPortalDeviceAirInterface extends \Google\Model
{
  public const RADIO_TECHNOLOGY_RADIO_TECHNOLOGY_UNSPECIFIED = 'RADIO_TECHNOLOGY_UNSPECIFIED';
  public const RADIO_TECHNOLOGY_E_UTRA = 'E_UTRA';
  public const RADIO_TECHNOLOGY_CAMBIUM_NETWORKS = 'CAMBIUM_NETWORKS';
  public const RADIO_TECHNOLOGY_FOUR_G_BBW_SAA_1 = 'FOUR_G_BBW_SAA_1';
  public const RADIO_TECHNOLOGY_NR = 'NR';
  public const RADIO_TECHNOLOGY_DOODLE_CBRS = 'DOODLE_CBRS';
  public const RADIO_TECHNOLOGY_CW = 'CW';
  public const RADIO_TECHNOLOGY_REDLINE = 'REDLINE';
  public const RADIO_TECHNOLOGY_TARANA_WIRELESS = 'TARANA_WIRELESS';
  public const RADIO_TECHNOLOGY_FAROS = 'FAROS';
  
  public $radioTechnology;
  
  public $supportedSpec;

  
  public function setRadioTechnology($radioTechnology)
  {
    $this->radioTechnology = $radioTechnology;
  }
  
  public function getRadioTechnology()
  {
    return $this->radioTechnology;
  }
  
  public function setSupportedSpec($supportedSpec)
  {
    $this->supportedSpec = $supportedSpec;
  }
  
  public function getSupportedSpec()
  {
    return $this->supportedSpec;
  }
}


class_alias(SasPortalDeviceAirInterface::class, 'Google_Service_SASPortalTesting_SasPortalDeviceAirInterface');
