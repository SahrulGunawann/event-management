<?php


namespace Google\Service\ShoppingContent;

class CollectionStatus extends \Google\Collection
{
  protected $collection_key = 'destinationStatuses';
  protected $collectionLevelIssusesType = CollectionStatusItemLevelIssue::class;
  protected $collectionLevelIssusesDataType = 'array';
  
  public $creationDate;
  protected $destinationStatusesType = CollectionStatusDestinationStatus::class;
  protected $destinationStatusesDataType = 'array';
  
  public $id;
  
  public $lastUpdateDate;

  
  public function setCollectionLevelIssuses($collectionLevelIssuses)
  {
    $this->collectionLevelIssuses = $collectionLevelIssuses;
  }
  
  public function getCollectionLevelIssuses()
  {
    return $this->collectionLevelIssuses;
  }
  
  public function setCreationDate($creationDate)
  {
    $this->creationDate = $creationDate;
  }
  
  public function getCreationDate()
  {
    return $this->creationDate;
  }
  
  public function setDestinationStatuses($destinationStatuses)
  {
    $this->destinationStatuses = $destinationStatuses;
  }
  
  public function getDestinationStatuses()
  {
    return $this->destinationStatuses;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLastUpdateDate($lastUpdateDate)
  {
    $this->lastUpdateDate = $lastUpdateDate;
  }
  
  public function getLastUpdateDate()
  {
    return $this->lastUpdateDate;
  }
}


class_alias(CollectionStatus::class, 'Google_Service_ShoppingContent_CollectionStatus');
