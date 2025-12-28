<?php


namespace Google\Service\TagManager;

class SyncStatus extends \Google\Model
{
  
  public $mergeConflict;
  
  public $syncError;

  
  public function setMergeConflict($mergeConflict)
  {
    $this->mergeConflict = $mergeConflict;
  }
  
  public function getMergeConflict()
  {
    return $this->mergeConflict;
  }
  
  public function setSyncError($syncError)
  {
    $this->syncError = $syncError;
  }
  
  public function getSyncError()
  {
    return $this->syncError;
  }
}


class_alias(SyncStatus::class, 'Google_Service_TagManager_SyncStatus');
