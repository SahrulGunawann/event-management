<?php


namespace Google\Service\TagManager;

class ListGtagConfigResponse extends \Google\Collection
{
  protected $collection_key = 'gtagConfig';
  protected $gtagConfigType = GtagConfig::class;
  protected $gtagConfigDataType = 'array';
  
  public $nextPageToken;

  
  public function setGtagConfig($gtagConfig)
  {
    $this->gtagConfig = $gtagConfig;
  }
  
  public function getGtagConfig()
  {
    return $this->gtagConfig;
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


class_alias(ListGtagConfigResponse::class, 'Google_Service_TagManager_ListGtagConfigResponse');
