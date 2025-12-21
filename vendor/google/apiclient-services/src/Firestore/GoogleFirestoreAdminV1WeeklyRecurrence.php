<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1WeeklyRecurrence extends \Google\Model
{
  
  public const DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_MONDAY = 'MONDAY';
  
  public const DAY_TUESDAY = 'TUESDAY';
  
  public const DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_THURSDAY = 'THURSDAY';
  
  public const DAY_FRIDAY = 'FRIDAY';
  
  public const DAY_SATURDAY = 'SATURDAY';
  
  public const DAY_SUNDAY = 'SUNDAY';
  
  public $day;

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
  }
}


class_alias(GoogleFirestoreAdminV1WeeklyRecurrence::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1WeeklyRecurrence');
