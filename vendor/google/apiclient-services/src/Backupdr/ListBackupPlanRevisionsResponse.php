<?php


namespace Google\Service\Backupdr;

class ListBackupPlanRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $backupPlanRevisionsType = BackupPlanRevision::class;
  protected $backupPlanRevisionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBackupPlanRevisions($backupPlanRevisions)
  {
    $this->backupPlanRevisions = $backupPlanRevisions;
  }
  
  public function getBackupPlanRevisions()
  {
    return $this->backupPlanRevisions;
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


class_alias(ListBackupPlanRevisionsResponse::class, 'Google_Service_Backupdr_ListBackupPlanRevisionsResponse');
