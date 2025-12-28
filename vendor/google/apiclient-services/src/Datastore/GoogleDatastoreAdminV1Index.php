<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1Index extends \Google\Collection
{
  
  public const ANCESTOR_ANCESTOR_MODE_UNSPECIFIED = 'ANCESTOR_MODE_UNSPECIFIED';
  
  public const ANCESTOR_NONE = 'NONE';
  
  public const ANCESTOR_ALL_ANCESTORS = 'ALL_ANCESTORS';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  protected $collection_key = 'properties';
  
  public $ancestor;
  
  public $indexId;
  
  public $kind;
  
  public $projectId;
  protected $propertiesType = GoogleDatastoreAdminV1IndexedProperty::class;
  protected $propertiesDataType = 'array';
  
  public $state;

  
  public function setAncestor($ancestor)
  {
    $this->ancestor = $ancestor;
  }
  
  public function getAncestor()
  {
    return $this->ancestor;
  }
  
  public function setIndexId($indexId)
  {
    $this->indexId = $indexId;
  }
  
  public function getIndexId()
  {
    return $this->indexId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleDatastoreAdminV1Index::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1Index');
