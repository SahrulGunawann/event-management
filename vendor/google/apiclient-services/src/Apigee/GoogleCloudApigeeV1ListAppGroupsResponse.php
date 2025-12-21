<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListAppGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'appGroups';
  protected $appGroupsType = GoogleCloudApigeeV1AppGroup::class;
  protected $appGroupsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setAppGroups($appGroups)
  {
    $this->appGroups = $appGroups;
  }
  
  public function getAppGroups()
  {
    return $this->appGroups;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(GoogleCloudApigeeV1ListAppGroupsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListAppGroupsResponse');
