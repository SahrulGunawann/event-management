<?php


namespace Google\Service\VMMigrationService;

class ListTargetProjectsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $targetProjectsType = TargetProject::class;
  protected $targetProjectsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTargetProjects($targetProjects)
  {
    $this->targetProjects = $targetProjects;
  }
  
  public function getTargetProjects()
  {
    return $this->targetProjects;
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


class_alias(ListTargetProjectsResponse::class, 'Google_Service_VMMigrationService_ListTargetProjectsResponse');
