<?php


namespace Google\Service\TagManager;

class ListWorkspacesResponse extends \Google\Collection
{
  protected $collection_key = 'workspace';
  
  public $nextPageToken;
  protected $workspaceType = Workspace::class;
  protected $workspaceDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWorkspace($workspace)
  {
    $this->workspace = $workspace;
  }
  
  public function getWorkspace()
  {
    return $this->workspace;
  }
}


class_alias(ListWorkspacesResponse::class, 'Google_Service_TagManager_ListWorkspacesResponse');
