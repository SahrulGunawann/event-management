<?php


namespace Google\Service\CloudComposer;

class ListUserWorkloadsConfigMapsResponse extends \Google\Collection
{
  protected $collection_key = 'userWorkloadsConfigMaps';
  
  public $nextPageToken;
  protected $userWorkloadsConfigMapsType = UserWorkloadsConfigMap::class;
  protected $userWorkloadsConfigMapsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserWorkloadsConfigMaps($userWorkloadsConfigMaps)
  {
    $this->userWorkloadsConfigMaps = $userWorkloadsConfigMaps;
  }
  
  public function getUserWorkloadsConfigMaps()
  {
    return $this->userWorkloadsConfigMaps;
  }
}


class_alias(ListUserWorkloadsConfigMapsResponse::class, 'Google_Service_CloudComposer_ListUserWorkloadsConfigMapsResponse');
