<?php


namespace Google\Service\Firestore;

class ListCollectionIdsResponse extends \Google\Collection
{
  protected $collection_key = 'collectionIds';
  
  public $collectionIds;
  
  public $nextPageToken;

  
  public function setCollectionIds($collectionIds)
  {
    $this->collectionIds = $collectionIds;
  }
  
  public function getCollectionIds()
  {
    return $this->collectionIds;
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


class_alias(ListCollectionIdsResponse::class, 'Google_Service_Firestore_ListCollectionIdsResponse');
