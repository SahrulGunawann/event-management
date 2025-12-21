<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListEnvironmentGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'environmentGroups';
  protected $environmentGroupsType = GoogleCloudApigeeV1EnvironmentGroup::class;
  protected $environmentGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEnvironmentGroups($environmentGroups)
  {
    $this->environmentGroups = $environmentGroups;
  }
  
  public function getEnvironmentGroups()
  {
    return $this->environmentGroups;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudApigeeV1ListEnvironmentGroupsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListEnvironmentGroupsResponse');
