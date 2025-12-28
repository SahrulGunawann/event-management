<?php


namespace Google\Service\FirebaseManagement;

class ListAvailableProjectsResponse extends \Google\Collection
{
  protected $collection_key = 'projectInfo';
  
  public $nextPageToken;
  protected $projectInfoType = ProjectInfo::class;
  protected $projectInfoDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProjectInfo($projectInfo)
  {
    $this->projectInfo = $projectInfo;
  }
  
  public function getProjectInfo()
  {
    return $this->projectInfo;
  }
}


class_alias(ListAvailableProjectsResponse::class, 'Google_Service_FirebaseManagement_ListAvailableProjectsResponse');
