<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1ErrorIssue extends \Google\Collection
{
  
  public const TYPE_ERROR_TYPE_UNSPECIFIED = 'ERROR_TYPE_UNSPECIFIED';
  
  public const TYPE_APPLICATION_NOT_RESPONDING = 'APPLICATION_NOT_RESPONDING';
  
  public const TYPE_CRASH = 'CRASH';
  
  public const TYPE_NON_FATAL = 'NON_FATAL';
  protected $collection_key = 'sampleErrorReports';
  protected $annotationsType = GooglePlayDeveloperReportingV1beta1IssueAnnotation::class;
  protected $annotationsDataType = 'array';
  
  public $cause;
  
  public $distinctUsers;
  protected $distinctUsersPercentType = GoogleTypeDecimal::class;
  protected $distinctUsersPercentDataType = '';
  
  public $errorReportCount;
  protected $firstAppVersionType = GooglePlayDeveloperReportingV1beta1AppVersion::class;
  protected $firstAppVersionDataType = '';
  protected $firstOsVersionType = GooglePlayDeveloperReportingV1beta1OsVersion::class;
  protected $firstOsVersionDataType = '';
  
  public $issueUri;
  protected $lastAppVersionType = GooglePlayDeveloperReportingV1beta1AppVersion::class;
  protected $lastAppVersionDataType = '';
  
  public $lastErrorReportTime;
  protected $lastOsVersionType = GooglePlayDeveloperReportingV1beta1OsVersion::class;
  protected $lastOsVersionDataType = '';
  
  public $location;
  
  public $name;
  
  public $sampleErrorReports;
  
  public $type;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCause($cause)
  {
    $this->cause = $cause;
  }
  
  public function getCause()
  {
    return $this->cause;
  }
  
  public function setDistinctUsers($distinctUsers)
  {
    $this->distinctUsers = $distinctUsers;
  }
  
  public function getDistinctUsers()
  {
    return $this->distinctUsers;
  }
  
  public function setDistinctUsersPercent(GoogleTypeDecimal $distinctUsersPercent)
  {
    $this->distinctUsersPercent = $distinctUsersPercent;
  }
  
  public function getDistinctUsersPercent()
  {
    return $this->distinctUsersPercent;
  }
  
  public function setErrorReportCount($errorReportCount)
  {
    $this->errorReportCount = $errorReportCount;
  }
  
  public function getErrorReportCount()
  {
    return $this->errorReportCount;
  }
  
  public function setFirstAppVersion(GooglePlayDeveloperReportingV1beta1AppVersion $firstAppVersion)
  {
    $this->firstAppVersion = $firstAppVersion;
  }
  
  public function getFirstAppVersion()
  {
    return $this->firstAppVersion;
  }
  
  public function setFirstOsVersion(GooglePlayDeveloperReportingV1beta1OsVersion $firstOsVersion)
  {
    $this->firstOsVersion = $firstOsVersion;
  }
  
  public function getFirstOsVersion()
  {
    return $this->firstOsVersion;
  }
  
  public function setIssueUri($issueUri)
  {
    $this->issueUri = $issueUri;
  }
  
  public function getIssueUri()
  {
    return $this->issueUri;
  }
  
  public function setLastAppVersion(GooglePlayDeveloperReportingV1beta1AppVersion $lastAppVersion)
  {
    $this->lastAppVersion = $lastAppVersion;
  }
  
  public function getLastAppVersion()
  {
    return $this->lastAppVersion;
  }
  
  public function setLastErrorReportTime($lastErrorReportTime)
  {
    $this->lastErrorReportTime = $lastErrorReportTime;
  }
  
  public function getLastErrorReportTime()
  {
    return $this->lastErrorReportTime;
  }
  
  public function setLastOsVersion(GooglePlayDeveloperReportingV1beta1OsVersion $lastOsVersion)
  {
    $this->lastOsVersion = $lastOsVersion;
  }
  
  public function getLastOsVersion()
  {
    return $this->lastOsVersion;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSampleErrorReports($sampleErrorReports)
  {
    $this->sampleErrorReports = $sampleErrorReports;
  }
  
  public function getSampleErrorReports()
  {
    return $this->sampleErrorReports;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1ErrorIssue::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1ErrorIssue');
