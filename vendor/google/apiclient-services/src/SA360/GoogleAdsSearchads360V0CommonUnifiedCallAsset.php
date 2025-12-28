<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonUnifiedCallAsset extends \Google\Collection
{
  
  public const CALL_CONVERSION_REPORTING_STATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CALL_CONVERSION_REPORTING_STATE_UNKNOWN = 'UNKNOWN';
  
  public const CALL_CONVERSION_REPORTING_STATE_DISABLED = 'DISABLED';
  
  public const CALL_CONVERSION_REPORTING_STATE_USE_ACCOUNT_LEVEL_CALL_CONVERSION_ACTION = 'USE_ACCOUNT_LEVEL_CALL_CONVERSION_ACTION';
  
  public const CALL_CONVERSION_REPORTING_STATE_USE_RESOURCE_LEVEL_CALL_CONVERSION_ACTION = 'USE_RESOURCE_LEVEL_CALL_CONVERSION_ACTION';
  protected $collection_key = 'adScheduleTargets';
  protected $adScheduleTargetsType = GoogleAdsSearchads360V0CommonAdScheduleInfo::class;
  protected $adScheduleTargetsDataType = 'array';
  
  public $callConversionAction;
  
  public $callConversionReportingState;
  
  public $callOnly;
  
  public $callTrackingEnabled;
  
  public $countryCode;
  
  public $endDate;
  
  public $phoneNumber;
  
  public $startDate;
  
  public $useSearcherTimeZone;

  
  public function setAdScheduleTargets($adScheduleTargets)
  {
    $this->adScheduleTargets = $adScheduleTargets;
  }
  
  public function getAdScheduleTargets()
  {
    return $this->adScheduleTargets;
  }
  
  public function setCallConversionAction($callConversionAction)
  {
    $this->callConversionAction = $callConversionAction;
  }
  
  public function getCallConversionAction()
  {
    return $this->callConversionAction;
  }
  
  public function setCallConversionReportingState($callConversionReportingState)
  {
    $this->callConversionReportingState = $callConversionReportingState;
  }
  
  public function getCallConversionReportingState()
  {
    return $this->callConversionReportingState;
  }
  
  public function setCallOnly($callOnly)
  {
    $this->callOnly = $callOnly;
  }
  
  public function getCallOnly()
  {
    return $this->callOnly;
  }
  
  public function setCallTrackingEnabled($callTrackingEnabled)
  {
    $this->callTrackingEnabled = $callTrackingEnabled;
  }
  
  public function getCallTrackingEnabled()
  {
    return $this->callTrackingEnabled;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setUseSearcherTimeZone($useSearcherTimeZone)
  {
    $this->useSearcherTimeZone = $useSearcherTimeZone;
  }
  
  public function getUseSearcherTimeZone()
  {
    return $this->useSearcherTimeZone;
  }
}


class_alias(GoogleAdsSearchads360V0CommonUnifiedCallAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonUnifiedCallAsset');
