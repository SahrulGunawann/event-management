<?php


namespace Google\Service\CloudResourceManager;

class SearchProjectsResponse extends \Google\Collection
{
  protected $collection_key = 'projects';
  
  public $nextPageToken;
  protected $projectsType = Project::class;
  protected $projectsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProjects($projects)
  {
    $this->projects = $projects;
  }
  
  public function getProjects()
  {
    return $this->projects;
  }
}


class_alias(SearchProjectsResponse::class, 'Google_Service_CloudResourceManager_SearchProjectsResponse');
