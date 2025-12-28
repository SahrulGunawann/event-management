<?php


namespace Google\Service\SecurityCommandCenter;

class ListMuteConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'muteConfigs';
  protected $muteConfigsType = GoogleCloudSecuritycenterV1MuteConfig::class;
  protected $muteConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMuteConfigs($muteConfigs)
  {
    $this->muteConfigs = $muteConfigs;
  }
  
  public function getMuteConfigs()
  {
    return $this->muteConfigs;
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


class_alias(ListMuteConfigsResponse::class, 'Google_Service_SecurityCommandCenter_ListMuteConfigsResponse');
