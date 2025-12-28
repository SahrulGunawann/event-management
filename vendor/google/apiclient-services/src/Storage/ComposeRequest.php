<?php


namespace Google\Service\Storage;

class ComposeRequest extends \Google\Collection
{
  protected $collection_key = 'sourceObjects';
  
  public $deleteSourceObjects;
  protected $destinationType = StorageObject::class;
  protected $destinationDataType = '';
  
  public $kind;
  protected $sourceObjectsType = ComposeRequestSourceObjects::class;
  protected $sourceObjectsDataType = 'array';

  
  public function setDeleteSourceObjects($deleteSourceObjects)
  {
    $this->deleteSourceObjects = $deleteSourceObjects;
  }
  
  public function getDeleteSourceObjects()
  {
    return $this->deleteSourceObjects;
  }
  
  public function setDestination(StorageObject $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSourceObjects($sourceObjects)
  {
    $this->sourceObjects = $sourceObjects;
  }
  
  public function getSourceObjects()
  {
    return $this->sourceObjects;
  }
}


class_alias(ComposeRequest::class, 'Google_Service_Storage_ComposeRequest');
