<?php


namespace Google\Service\Dfareporting;

class MeasurementPartnerAdvertiserLink extends \Google\Model
{
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_UNLINKED = 'MEASUREMENT_PARTNER_UNLINKED';
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_LINKED = 'MEASUREMENT_PARTNER_LINKED';
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_LINK_PENDING = 'MEASUREMENT_PARTNER_LINK_PENDING';
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_LINK_FAILURE = 'MEASUREMENT_PARTNER_LINK_FAILURE';
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_LINK_OPT_OUT = 'MEASUREMENT_PARTNER_LINK_OPT_OUT';
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_LINK_OPT_OUT_PENDING = 'MEASUREMENT_PARTNER_LINK_OPT_OUT_PENDING';
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_LINK_WRAPPING_PENDING = 'MEASUREMENT_PARTNER_LINK_WRAPPING_PENDING';
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_MODE_CHANGE_PENDING = 'MEASUREMENT_PARTNER_MODE_CHANGE_PENDING';
  
  public const LINK_STATUS_MEASUREMENT_PARTNER_UNLINK_PENDING = 'MEASUREMENT_PARTNER_UNLINK_PENDING';
  public const MEASUREMENT_PARTNER_NONE = 'NONE';
  public const MEASUREMENT_PARTNER_INTEGRAL_AD_SCIENCE = 'INTEGRAL_AD_SCIENCE';
  public const MEASUREMENT_PARTNER_DOUBLE_VERIFY = 'DOUBLE_VERIFY';
  
  public $linkStatus;
  
  public $measurementPartner;
  
  public $partnerAdvertiserId;

  
  public function setLinkStatus($linkStatus)
  {
    $this->linkStatus = $linkStatus;
  }
  
  public function getLinkStatus()
  {
    return $this->linkStatus;
  }
  
  public function setMeasurementPartner($measurementPartner)
  {
    $this->measurementPartner = $measurementPartner;
  }
  
  public function getMeasurementPartner()
  {
    return $this->measurementPartner;
  }
  
  public function setPartnerAdvertiserId($partnerAdvertiserId)
  {
    $this->partnerAdvertiserId = $partnerAdvertiserId;
  }
  
  public function getPartnerAdvertiserId()
  {
    return $this->partnerAdvertiserId;
  }
}


class_alias(MeasurementPartnerAdvertiserLink::class, 'Google_Service_Dfareporting_MeasurementPartnerAdvertiserLink');
