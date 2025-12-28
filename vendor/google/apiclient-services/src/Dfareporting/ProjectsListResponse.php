<?php


namespace Google\Service\Dfareporting;

class ProjectsListResponse extends \Google\Collection
{
  protected $collection_key = 'projects';
  
  public $kind;
  
  public $nextPageToken;
  protected $projectsType = Project::class;
  protected $projectsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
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


class_alias(ProjectsListResponse::class, 'Google_Service_Dfareporting_ProjectsListResponse');
