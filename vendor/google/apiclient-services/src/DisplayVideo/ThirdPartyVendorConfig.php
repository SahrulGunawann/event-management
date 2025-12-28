<?php


namespace Google\Service\DisplayVideo;

class ThirdPartyVendorConfig extends \Google\Model
{
  
  public const VENDOR_THIRD_PARTY_VENDOR_UNSPECIFIED = 'THIRD_PARTY_VENDOR_UNSPECIFIED';
  
  public const VENDOR_THIRD_PARTY_VENDOR_MOAT = 'THIRD_PARTY_VENDOR_MOAT';
  
  public const VENDOR_THIRD_PARTY_VENDOR_DOUBLE_VERIFY = 'THIRD_PARTY_VENDOR_DOUBLE_VERIFY';
  
  public const VENDOR_THIRD_PARTY_VENDOR_INTEGRAL_AD_SCIENCE = 'THIRD_PARTY_VENDOR_INTEGRAL_AD_SCIENCE';
  
  public const VENDOR_THIRD_PARTY_VENDOR_COMSCORE = 'THIRD_PARTY_VENDOR_COMSCORE';
  
  public const VENDOR_THIRD_PARTY_VENDOR_TELEMETRY = 'THIRD_PARTY_VENDOR_TELEMETRY';
  
  public const VENDOR_THIRD_PARTY_VENDOR_MEETRICS = 'THIRD_PARTY_VENDOR_MEETRICS';
  
  public const VENDOR_THIRD_PARTY_VENDOR_ZEFR = 'THIRD_PARTY_VENDOR_ZEFR';
  
  public const VENDOR_THIRD_PARTY_VENDOR_NIELSEN = 'THIRD_PARTY_VENDOR_NIELSEN';
  
  public const VENDOR_THIRD_PARTY_VENDOR_KANTAR = 'THIRD_PARTY_VENDOR_KANTAR';
  
  public const VENDOR_THIRD_PARTY_VENDOR_DYNATA = 'THIRD_PARTY_VENDOR_DYNATA';
  
  public const VENDOR_THIRD_PARTY_VENDOR_TRANSUNION = 'THIRD_PARTY_VENDOR_TRANSUNION';
  
  public $placementId;
  
  public $vendor;

  
  public function setPlacementId($placementId)
  {
    $this->placementId = $placementId;
  }
  
  public function getPlacementId()
  {
    return $this->placementId;
  }
  
  public function setVendor($vendor)
  {
    $this->vendor = $vendor;
  }
  
  public function getVendor()
  {
    return $this->vendor;
  }
}


class_alias(ThirdPartyVendorConfig::class, 'Google_Service_DisplayVideo_ThirdPartyVendorConfig');
