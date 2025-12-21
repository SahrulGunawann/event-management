<?php


namespace Google\Service\MigrationCenterAPI;

class ListPreferenceSetsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $preferenceSetsType = PreferenceSet::class;
  protected $preferenceSetsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPreferenceSets($preferenceSets)
  {
    $this->preferenceSets = $preferenceSets;
  }
  
  public function getPreferenceSets()
  {
    return $this->preferenceSets;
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


class_alias(ListPreferenceSetsResponse::class, 'Google_Service_MigrationCenterAPI_ListPreferenceSetsResponse');
