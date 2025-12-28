<?php


namespace Google\Service\Datastore;

class AllocateIdsRequest extends \Google\Collection
{
  protected $collection_key = 'keys';
  
  public $databaseId;
  protected $keysType = Key::class;
  protected $keysDataType = 'array';

  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
  }
}


class_alias(AllocateIdsRequest::class, 'Google_Service_Datastore_AllocateIdsRequest');
