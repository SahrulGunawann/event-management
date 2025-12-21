<?php


namespace Google\Service\Localservices;

class GoogleAdsHomeservicesLocalservicesV1DetailedLeadReport extends \Google\Model
{
  
  public const CHARGE_STATUS_CHARGE_STATUS_UNSPECIFIED = 'CHARGE_STATUS_UNSPECIFIED';
  
  public const CHARGE_STATUS_CHARGED = 'CHARGED';
  
  public const CHARGE_STATUS_NOT_CHARGED = 'NOT_CHARGED';
  
  public const LEAD_TYPE_LEAD_TYPE_UNSPECIFIED = 'LEAD_TYPE_UNSPECIFIED';
  
  public const LEAD_TYPE_MESSAGE = 'MESSAGE';
  
  public const LEAD_TYPE_PHONE_CALL = 'PHONE_CALL';
  
  public const LEAD_TYPE_BOOKING = 'BOOKING';
  
  public $accountId;
  protected $aggregatorInfoType = GoogleAdsHomeservicesLocalservicesV1AggregatorInfo::class;
  protected $aggregatorInfoDataType = '';
  protected $bookingLeadType = GoogleAdsHomeservicesLocalservicesV1BookingLead::class;
  protected $bookingLeadDataType = '';
  
  public $businessName;
  
  public $chargeStatus;
  
  public $currencyCode;
  
  public $disputeStatus;
  
  public $geo;
  
  public $googleAdsLeadId;
  
  public $leadCategory;
  
  public $leadCreationTimestamp;
  
  public $leadId;
  
  public $leadPrice;
  
  public $leadType;
  protected $messageLeadType = GoogleAdsHomeservicesLocalservicesV1MessageLead::class;
  protected $messageLeadDataType = '';
  protected $phoneLeadType = GoogleAdsHomeservicesLocalservicesV1PhoneLead::class;
  protected $phoneLeadDataType = '';
  protected $timezoneType = GoogleTypeTimeZone::class;
  protected $timezoneDataType = '';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAggregatorInfo(GoogleAdsHomeservicesLocalservicesV1AggregatorInfo $aggregatorInfo)
  {
    $this->aggregatorInfo = $aggregatorInfo;
  }
  
  public function getAggregatorInfo()
  {
    return $this->aggregatorInfo;
  }
  
  public function setBookingLead(GoogleAdsHomeservicesLocalservicesV1BookingLead $bookingLead)
  {
    $this->bookingLead = $bookingLead;
  }
  
  public function getBookingLead()
  {
    return $this->bookingLead;
  }
  
  public function setBusinessName($businessName)
  {
    $this->businessName = $businessName;
  }
  
  public function getBusinessName()
  {
    return $this->businessName;
  }
  
  public function setChargeStatus($chargeStatus)
  {
    $this->chargeStatus = $chargeStatus;
  }
  
  public function getChargeStatus()
  {
    return $this->chargeStatus;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDisputeStatus($disputeStatus)
  {
    $this->disputeStatus = $disputeStatus;
  }
  
  public function getDisputeStatus()
  {
    return $this->disputeStatus;
  }
  
  public function setGeo($geo)
  {
    $this->geo = $geo;
  }
  
  public function getGeo()
  {
    return $this->geo;
  }
  
  public function setGoogleAdsLeadId($googleAdsLeadId)
  {
    $this->googleAdsLeadId = $googleAdsLeadId;
  }
  
  public function getGoogleAdsLeadId()
  {
    return $this->googleAdsLeadId;
  }
  
  public function setLeadCategory($leadCategory)
  {
    $this->leadCategory = $leadCategory;
  }
  
  public function getLeadCategory()
  {
    return $this->leadCategory;
  }
  
  public function setLeadCreationTimestamp($leadCreationTimestamp)
  {
    $this->leadCreationTimestamp = $leadCreationTimestamp;
  }
  
  public function getLeadCreationTimestamp()
  {
    return $this->leadCreationTimestamp;
  }
  
  public function setLeadId($leadId)
  {
    $this->leadId = $leadId;
  }
  
  public function getLeadId()
  {
    return $this->leadId;
  }
  public function setLeadPrice($leadPrice)
  {
    $this->leadPrice = $leadPrice;
  }
  public function getLeadPrice()
  {
    return $this->leadPrice;
  }
  
  public function setLeadType($leadType)
  {
    $this->leadType = $leadType;
  }
  
  public function getLeadType()
  {
    return $this->leadType;
  }
  
  public function setMessageLead(GoogleAdsHomeservicesLocalservicesV1MessageLead $messageLead)
  {
    $this->messageLead = $messageLead;
  }
  
  public function getMessageLead()
  {
    return $this->messageLead;
  }
  
  public function setPhoneLead(GoogleAdsHomeservicesLocalservicesV1PhoneLead $phoneLead)
  {
    $this->phoneLead = $phoneLead;
  }
  
  public function getPhoneLead()
  {
    return $this->phoneLead;
  }
  
  public function setTimezone(GoogleTypeTimeZone $timezone)
  {
    $this->timezone = $timezone;
  }
  
  public function getTimezone()
  {
    return $this->timezone;
  }
}


class_alias(GoogleAdsHomeservicesLocalservicesV1DetailedLeadReport::class, 'Google_Service_Localservices_GoogleAdsHomeservicesLocalservicesV1DetailedLeadReport');
