<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1Index extends \Google\Collection
{
  
  public const API_SCOPE_ANY_API = 'ANY_API';
  
  public const API_SCOPE_DATASTORE_MODE_API = 'DATASTORE_MODE_API';
  
  public const API_SCOPE_MONGODB_COMPATIBLE_API = 'MONGODB_COMPATIBLE_API';
  
  public const DENSITY_DENSITY_UNSPECIFIED = 'DENSITY_UNSPECIFIED';
  
  public const DENSITY_SPARSE_ALL = 'SPARSE_ALL';
  
  public const DENSITY_SPARSE_ANY = 'SPARSE_ANY';
  
  public const DENSITY_DENSE = 'DENSE';
  
  public const QUERY_SCOPE_QUERY_SCOPE_UNSPECIFIED = 'QUERY_SCOPE_UNSPECIFIED';
  
  public const QUERY_SCOPE_COLLECTION = 'COLLECTION';
  
  public const QUERY_SCOPE_COLLECTION_GROUP = 'COLLECTION_GROUP';
  
  public const QUERY_SCOPE_COLLECTION_RECURSIVE = 'COLLECTION_RECURSIVE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_NEEDS_REPAIR = 'NEEDS_REPAIR';
  protected $collection_key = 'fields';
  
  public $apiScope;
  
  public $density;
  protected $fieldsType = GoogleFirestoreAdminV1IndexField::class;
  protected $fieldsDataType = 'array';
  
  public $multikey;
  
  public $name;
  
  public $queryScope;
  
  public $shardCount;
  
  public $state;
  
  public $unique;

  
  public function setApiScope($apiScope)
  {
    $this->apiScope = $apiScope;
  }
  
  public function getApiScope()
  {
    return $this->apiScope;
  }
  
  public function setDensity($density)
  {
    $this->density = $density;
  }
  
  public function getDensity()
  {
    return $this->density;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setMultikey($multikey)
  {
    $this->multikey = $multikey;
  }
  
  public function getMultikey()
  {
    return $this->multikey;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQueryScope($queryScope)
  {
    $this->queryScope = $queryScope;
  }
  
  public function getQueryScope()
  {
    return $this->queryScope;
  }
  
  public function setShardCount($shardCount)
  {
    $this->shardCount = $shardCount;
  }
  
  public function getShardCount()
  {
    return $this->shardCount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUnique($unique)
  {
    $this->unique = $unique;
  }
  
  public function getUnique()
  {
    return $this->unique;
  }
}


class_alias(GoogleFirestoreAdminV1Index::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1Index');
