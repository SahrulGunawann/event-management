<?php


namespace Google\Service\Backupdr;

class ListBackupPlanAssociationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupPlanAssociationsType = BackupPlanAssociation::class;
  protected $backupPlanAssociationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackupPlanAssociations($backupPlanAssociations)
  {
    $this->backupPlanAssociations = $backupPlanAssociations;
  }
  
  public function getBackupPlanAssociations()
  {
    return $this->backupPlanAssociations;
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


class_alias(ListBackupPlanAssociationsResponse::class, 'Google_Service_Backupdr_ListBackupPlanAssociationsResponse');
