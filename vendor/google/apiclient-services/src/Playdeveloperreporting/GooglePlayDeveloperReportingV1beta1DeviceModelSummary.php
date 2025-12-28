<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1DeviceModelSummary extends \Google\Model
{
  protected $deviceIdType = GooglePlayDeveloperReportingV1beta1DeviceId::class;
  protected $deviceIdDataType = '';
  
  public $deviceUri;
  
  public $marketingName;

  
  public function setDeviceId(GooglePlayDeveloperReportingV1beta1DeviceId $deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDeviceUri($deviceUri)
  {
    $this->deviceUri = $deviceUri;
  }
  
  public function getDeviceUri()
  {
    return $this->deviceUri;
  }
  
  public function setMarketingName($marketingName)
  {
    $this->marketingName = $marketingName;
  }
  
  public function getMarketingName()
  {
    return $this->marketingName;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1DeviceModelSummary::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1DeviceModelSummary');
