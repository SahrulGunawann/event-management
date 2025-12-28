<?php


namespace Google\Service\Dataform;

class ListWorkspacesResponse extends \Google\Collection
{
  protected $collection_key = 'workspaces';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workspacesType = Workspace::class;
  protected $workspacesDataType = 'array';

  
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
  
  public function setWorkspaces($workspaces)
  {
    $this->workspaces = $workspaces;
  }
  
  public function getWorkspaces()
  {
    return $this->workspaces;
  }
}


class_alias(ListWorkspacesResponse::class, 'Google_Service_Dataform_ListWorkspacesResponse');
