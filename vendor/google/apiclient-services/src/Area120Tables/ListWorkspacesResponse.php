<?php


namespace Google\Service\Area120Tables;

class ListWorkspacesResponse extends \Google\Collection
{
  protected $collection_key = 'workspaces';
  
  public $nextPageToken;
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
  
  public function setWorkspaces($workspaces)
  {
    $this->workspaces = $workspaces;
  }
  
  public function getWorkspaces()
  {
    return $this->workspaces;
  }
}


class_alias(ListWorkspacesResponse::class, 'Google_Service_Area120Tables_ListWorkspacesResponse');
