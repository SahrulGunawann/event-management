<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ErrorsSearchAds360Error extends \Google\Model
{
  protected $detailsType = GoogleAdsSearchads360V0ErrorsErrorDetails::class;
  protected $detailsDataType = '';
  protected $errorCodeType = GoogleAdsSearchads360V0ErrorsErrorCode::class;
  protected $errorCodeDataType = '';
  protected $locationType = GoogleAdsSearchads360V0ErrorsErrorLocation::class;
  protected $locationDataType = '';
  
  public $message;
  protected $triggerType = GoogleAdsSearchads360V0CommonValue::class;
  protected $triggerDataType = '';

  
  public function setDetails(GoogleAdsSearchads360V0ErrorsErrorDetails $details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setErrorCode(GoogleAdsSearchads360V0ErrorsErrorCode $errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setLocation(GoogleAdsSearchads360V0ErrorsErrorLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setTrigger(GoogleAdsSearchads360V0CommonValue $trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
}


class_alias(GoogleAdsSearchads360V0ErrorsSearchAds360Error::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ErrorsSearchAds360Error');
