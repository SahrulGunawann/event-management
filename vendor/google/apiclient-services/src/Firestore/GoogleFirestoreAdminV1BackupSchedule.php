<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1BackupSchedule extends \Google\Model
{
  
  public $createTime;
  protected $dailyRecurrenceType = GoogleFirestoreAdminV1DailyRecurrence::class;
  protected $dailyRecurrenceDataType = '';
  
  public $name;
  
  public $retention;
  
  public $updateTime;
  protected $weeklyRecurrenceType = GoogleFirestoreAdminV1WeeklyRecurrence::class;
  protected $weeklyRecurrenceDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDailyRecurrence(GoogleFirestoreAdminV1DailyRecurrence $dailyRecurrence)
  {
    $this->dailyRecurrence = $dailyRecurrence;
  }
  
  public function getDailyRecurrence()
  {
    return $this->dailyRecurrence;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRetention($retention)
  {
    $this->retention = $retention;
  }
  
  public function getRetention()
  {
    return $this->retention;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWeeklyRecurrence(GoogleFirestoreAdminV1WeeklyRecurrence $weeklyRecurrence)
  {
    $this->weeklyRecurrence = $weeklyRecurrence;
  }
  
  public function getWeeklyRecurrence()
  {
    return $this->weeklyRecurrence;
  }
}


class_alias(GoogleFirestoreAdminV1BackupSchedule::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1BackupSchedule');
