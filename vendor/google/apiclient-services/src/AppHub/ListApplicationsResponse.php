<?php


namespace Google\Service\AppHub;

class ListApplicationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $applicationsType = Application::class;
  protected $applicationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setApplications($applications)
  {
    $this->applications = $applications;
  }
  
  public function getApplications()
  {
    return $this->applications;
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


class_alias(ListApplicationsResponse::class, 'Google_Service_AppHub_ListApplicationsResponse');
