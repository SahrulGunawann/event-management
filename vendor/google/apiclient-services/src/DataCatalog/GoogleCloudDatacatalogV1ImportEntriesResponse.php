<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ImportEntriesResponse extends \Google\Model
{
  
  public $deletedEntriesCount;
  
  public $upsertedEntriesCount;

  
  public function setDeletedEntriesCount($deletedEntriesCount)
  {
    $this->deletedEntriesCount = $deletedEntriesCount;
  }
  
  public function getDeletedEntriesCount()
  {
    return $this->deletedEntriesCount;
  }
  
  public function setUpsertedEntriesCount($upsertedEntriesCount)
  {
    $this->upsertedEntriesCount = $upsertedEntriesCount;
  }
  
  public function getUpsertedEntriesCount()
  {
    return $this->upsertedEntriesCount;
  }
}


class_alias(GoogleCloudDatacatalogV1ImportEntriesResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ImportEntriesResponse');
