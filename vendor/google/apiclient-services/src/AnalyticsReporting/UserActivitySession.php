<?php


namespace Google\Service\AnalyticsReporting;

class UserActivitySession extends \Google\Collection
{
  protected $collection_key = 'activities';
  protected $activitiesType = Activity::class;
  protected $activitiesDataType = 'array';
  
  public $dataSource;
  
  public $deviceCategory;
  
  public $platform;
  
  public $sessionDate;
  
  public $sessionId;

  
  public function setActivities($activities)
  {
    $this->activities = $activities;
  }
  
  public function getActivities()
  {
    return $this->activities;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setDeviceCategory($deviceCategory)
  {
    $this->deviceCategory = $deviceCategory;
  }
  
  public function getDeviceCategory()
  {
    return $this->deviceCategory;
  }
  
  public function setPlatform($platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  
  public function setSessionDate($sessionDate)
  {
    $this->sessionDate = $sessionDate;
  }
  
  public function getSessionDate()
  {
    return $this->sessionDate;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
}


class_alias(UserActivitySession::class, 'Google_Service_AnalyticsReporting_UserActivitySession');
