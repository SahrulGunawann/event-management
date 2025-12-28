<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1ErrorReport extends \Google\Model
{
  
  public const TYPE_ERROR_TYPE_UNSPECIFIED = 'ERROR_TYPE_UNSPECIFIED';
  
  public const TYPE_APPLICATION_NOT_RESPONDING = 'APPLICATION_NOT_RESPONDING';
  
  public const TYPE_CRASH = 'CRASH';
  
  public const TYPE_NON_FATAL = 'NON_FATAL';
  protected $appVersionType = GooglePlayDeveloperReportingV1beta1AppVersion::class;
  protected $appVersionDataType = '';
  protected $deviceModelType = GooglePlayDeveloperReportingV1beta1DeviceModelSummary::class;
  protected $deviceModelDataType = '';
  
  public $eventTime;
  
  public $issue;
  
  public $name;
  protected $osVersionType = GooglePlayDeveloperReportingV1beta1OsVersion::class;
  protected $osVersionDataType = '';
  
  public $reportText;
  
  public $type;
  
  public $vcsInformation;

  
  public function setAppVersion(GooglePlayDeveloperReportingV1beta1AppVersion $appVersion)
  {
    $this->appVersion = $appVersion;
  }
  
  public function getAppVersion()
  {
    return $this->appVersion;
  }
  
  public function setDeviceModel(GooglePlayDeveloperReportingV1beta1DeviceModelSummary $deviceModel)
  {
    $this->deviceModel = $deviceModel;
  }
  
  public function getDeviceModel()
  {
    return $this->deviceModel;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setIssue($issue)
  {
    $this->issue = $issue;
  }
  
  public function getIssue()
  {
    return $this->issue;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsVersion(GooglePlayDeveloperReportingV1beta1OsVersion $osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setReportText($reportText)
  {
    $this->reportText = $reportText;
  }
  
  public function getReportText()
  {
    return $this->reportText;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVcsInformation($vcsInformation)
  {
    $this->vcsInformation = $vcsInformation;
  }
  
  public function getVcsInformation()
  {
    return $this->vcsInformation;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1ErrorReport::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1ErrorReport');
