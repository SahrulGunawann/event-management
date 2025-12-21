<?php


namespace Google\Service\CloudSearch;

class ListUnmappedIdentitiesResponse extends \Google\Collection
{
  protected $collection_key = 'unmappedIdentities';
  
  public $nextPageToken;
  protected $unmappedIdentitiesType = UnmappedIdentity::class;
  protected $unmappedIdentitiesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnmappedIdentities($unmappedIdentities)
  {
    $this->unmappedIdentities = $unmappedIdentities;
  }
  
  public function getUnmappedIdentities()
  {
    return $this->unmappedIdentities;
  }
}


class_alias(ListUnmappedIdentitiesResponse::class, 'Google_Service_CloudSearch_ListUnmappedIdentitiesResponse');
