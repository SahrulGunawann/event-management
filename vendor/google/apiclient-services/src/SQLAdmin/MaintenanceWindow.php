<?php


namespace Google\Service\SQLAdmin;

class MaintenanceWindow extends \Google\Model
{
  
  public const UPDATE_TRACK_SQL_UPDATE_TRACK_UNSPECIFIED = 'SQL_UPDATE_TRACK_UNSPECIFIED';
  
  public const UPDATE_TRACK_canary = 'canary';
  
  public const UPDATE_TRACK_stable = 'stable';
  
  public const UPDATE_TRACK_week5 = 'week5';
  
  public $day;
  
  public $hour;
  
  public $kind;
  
  public $updateTrack;

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
  }
  
  public function setHour($hour)
  {
    $this->hour = $hour;
  }
  
  public function getHour()
  {
    return $this->hour;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUpdateTrack($updateTrack)
  {
    $this->updateTrack = $updateTrack;
  }
  
  public function getUpdateTrack()
  {
    return $this->updateTrack;
  }
}


class_alias(MaintenanceWindow::class, 'Google_Service_SQLAdmin_MaintenanceWindow');
