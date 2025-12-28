<?php


namespace Google\Service\BackupforGKE;

class ListBackupPlanBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupPlanBindingsType = BackupPlanBinding::class;
  protected $backupPlanBindingsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackupPlanBindings($backupPlanBindings)
  {
    $this->backupPlanBindings = $backupPlanBindings;
  }
  
  public function getBackupPlanBindings()
  {
    return $this->backupPlanBindings;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListBackupPlanBindingsResponse::class, 'Google_Service_BackupforGKE_ListBackupPlanBindingsResponse');
