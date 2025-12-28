<?php


namespace Google\Service\CloudHealthcare;

class ListUserDataMappingsResponse extends \Google\Collection
{
  protected $collection_key = 'userDataMappings';
  
  public $nextPageToken;
  protected $userDataMappingsType = UserDataMapping::class;
  protected $userDataMappingsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserDataMappings($userDataMappings)
  {
    $this->userDataMappings = $userDataMappings;
  }
  
  public function getUserDataMappings()
  {
    return $this->userDataMappings;
  }
}


class_alias(ListUserDataMappingsResponse::class, 'Google_Service_CloudHealthcare_ListUserDataMappingsResponse');
