<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1ListGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'groups';
  protected $groupsType = GoogleFirebaseAppdistroV1Group::class;
  protected $groupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setGroups($groups)
  {
    $this->groups = $groups;
  }
  
  public function getGroups()
  {
    return $this->groups;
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


class_alias(GoogleFirebaseAppdistroV1ListGroupsResponse::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1ListGroupsResponse');
