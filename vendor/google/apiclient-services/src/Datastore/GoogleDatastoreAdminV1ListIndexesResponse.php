<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1ListIndexesResponse extends \Google\Collection
{
  protected $collection_key = 'indexes';
  protected $indexesType = GoogleDatastoreAdminV1Index::class;
  protected $indexesDataType = 'array';
  
  public $nextPageToken;

  
  public function setIndexes($indexes)
  {
    $this->indexes = $indexes;
  }
  
  public function getIndexes()
  {
    return $this->indexes;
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


class_alias(GoogleDatastoreAdminV1ListIndexesResponse::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1ListIndexesResponse');
