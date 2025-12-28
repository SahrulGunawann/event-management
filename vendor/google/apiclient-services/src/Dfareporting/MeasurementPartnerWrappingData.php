<?php


namespace Google\Service\Dfareporting;

class MeasurementPartnerWrappingData extends \Google\Model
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
  public const TAG_WRAPPING_MODE_NONE = 'NONE';
  public const TAG_WRAPPING_MODE_BLOCKING = 'BLOCKING';
  public const TAG_WRAPPING_MODE_MONITORING = 'MONITORING';
  public const TAG_WRAPPING_MODE_MONITORING_READ_ONLY = 'MONITORING_READ_ONLY';
  public const TAG_WRAPPING_MODE_VIDEO_PIXEL_MONITORING = 'VIDEO_PIXEL_MONITORING';
  public const TAG_WRAPPING_MODE_TRACKING = 'TRACKING';
  public const TAG_WRAPPING_MODE_VPAID_MONITORING = 'VPAID_MONITORING';
  public const TAG_WRAPPING_MODE_VPAID_BLOCKING = 'VPAID_BLOCKING';
  public const TAG_WRAPPING_MODE_NON_VPAID_MONITORING = 'NON_VPAID_MONITORING';
  public const TAG_WRAPPING_MODE_VPAID_ONLY_MONITORING = 'VPAID_ONLY_MONITORING';
  public const TAG_WRAPPING_MODE_VPAID_ONLY_BLOCKING = 'VPAID_ONLY_BLOCKING';
  public const TAG_WRAPPING_MODE_VPAID_ONLY_FILTERING = 'VPAID_ONLY_FILTERING';
  public const TAG_WRAPPING_MODE_VPAID_FILTERING = 'VPAID_FILTERING';
  public const TAG_WRAPPING_MODE_NON_VPAID_FILTERING = 'NON_VPAID_FILTERING';
  public const TAG_WRAPPING_MODE_BLOCKING_FILTERING_VPAID = 'BLOCKING_FILTERING_VPAID';
  public const TAG_WRAPPING_MODE_BLOCKING_FILTERING_VPAID_ONLY = 'BLOCKING_FILTERING_VPAID_ONLY';
  
  public $linkStatus;
  
  public $measurementPartner;
  
  public $tagWrappingMode;
  
  public $wrappedTag;

  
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
  
  public function setTagWrappingMode($tagWrappingMode)
  {
    $this->tagWrappingMode = $tagWrappingMode;
  }
  
  public function getTagWrappingMode()
  {
    return $this->tagWrappingMode;
  }
  
  public function setWrappedTag($wrappedTag)
  {
    $this->wrappedTag = $wrappedTag;
  }
  
  public function getWrappedTag()
  {
    return $this->wrappedTag;
  }
}


class_alias(MeasurementPartnerWrappingData::class, 'Google_Service_Dfareporting_MeasurementPartnerWrappingData');
