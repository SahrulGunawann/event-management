<?php


namespace Google\Service\TagManager;

class SyncWorkspaceResponse extends \Google\Collection
{
  protected $collection_key = 'mergeConflict';
  protected $mergeConflictType = MergeConflict::class;
  protected $mergeConflictDataType = 'array';
  protected $syncStatusType = SyncStatus::class;
  protected $syncStatusDataType = '';

  
  public function setMergeConflict($mergeConflict)
  {
    $this->mergeConflict = $mergeConflict;
  }
  
  public function getMergeConflict()
  {
    return $this->mergeConflict;
  }
  
  public function setSyncStatus(SyncStatus $syncStatus)
  {
    $this->syncStatus = $syncStatus;
  }
  
  public function getSyncStatus()
  {
    return $this->syncStatus;
  }
}


class_alias(SyncWorkspaceResponse::class, 'Google_Service_TagManager_SyncWorkspaceResponse');
