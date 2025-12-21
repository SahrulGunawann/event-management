<?php


namespace Google\Service\Dataform;

class ListReleaseConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $releaseConfigsType = ReleaseConfig::class;
  protected $releaseConfigsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReleaseConfigs($releaseConfigs)
  {
    $this->releaseConfigs = $releaseConfigs;
  }
  
  public function getReleaseConfigs()
  {
    return $this->releaseConfigs;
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


class_alias(ListReleaseConfigsResponse::class, 'Google_Service_Dataform_ListReleaseConfigsResponse');
