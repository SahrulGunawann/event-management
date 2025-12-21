<?php


namespace Google\Service\Firestore;

class CollectionSelector extends \Google\Model
{
  
  public $allDescendants;
  
  public $collectionId;

  
  public function setAllDescendants($allDescendants)
  {
    $this->allDescendants = $allDescendants;
  }
  
  public function getAllDescendants()
  {
    return $this->allDescendants;
  }
  
  public function setCollectionId($collectionId)
  {
    $this->collectionId = $collectionId;
  }
  
  public function getCollectionId()
  {
    return $this->collectionId;
  }
}


class_alias(CollectionSelector::class, 'Google_Service_Firestore_CollectionSelector');
