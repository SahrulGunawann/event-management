<?php


namespace Google\Service\CloudSearch;

class ListItemNamesForUnmappedIdentityResponse extends \Google\Collection
{
  protected $collection_key = 'itemNames';
  
  public $itemNames;
  
  public $nextPageToken;

  
  public function setItemNames($itemNames)
  {
    $this->itemNames = $itemNames;
  }
  
  public function getItemNames()
  {
    return $this->itemNames;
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


class_alias(ListItemNamesForUnmappedIdentityResponse::class, 'Google_Service_CloudSearch_ListItemNamesForUnmappedIdentityResponse');
