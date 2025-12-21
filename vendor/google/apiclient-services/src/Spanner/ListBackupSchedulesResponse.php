<?php


namespace Google\Service\Spanner;

class ListBackupSchedulesResponse extends \Google\Collection
{
  protected $collection_key = 'backupSchedules';
  protected $backupSchedulesType = BackupSchedule::class;
  protected $backupSchedulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setBackupSchedules($backupSchedules)
  {
    $this->backupSchedules = $backupSchedules;
  }
  
  public function getBackupSchedules()
  {
    return $this->backupSchedules;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListBackupSchedulesResponse::class, 'Google_Service_Spanner_ListBackupSchedulesResponse');
