<?php


namespace Google\Service\TagManager;

class GetWorkspaceStatusResponse extends \Google\Collection
{
  protected $collection_key = 'workspaceChange';
  protected $mergeConflictType = MergeConflict::class;
  protected $mergeConflictDataType = 'array';
  protected $workspaceChangeType = Entity::class;
  protected $workspaceChangeDataType = 'array';

  
  public function setMergeConflict($mergeConflict)
  {
    $this->mergeConflict = $mergeConflict;
  }
  
  public function getMergeConflict()
  {
    return $this->mergeConflict;
  }
  
  public function setWorkspaceChange($workspaceChange)
  {
    $this->workspaceChange = $workspaceChange;
  }
  
  public function getWorkspaceChange()
  {
    return $this->workspaceChange;
  }
}


class_alias(GetWorkspaceStatusResponse::class, 'Google_Service_TagManager_GetWorkspaceStatusResponse');
