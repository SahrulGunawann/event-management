<?php


namespace Google\Service\Datastore;

class AllocateIdsResponse extends \Google\Collection
{
  protected $collection_key = 'keys';
  protected $keysType = Key::class;
  protected $keysDataType = 'array';

  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
  }
}


class_alias(AllocateIdsResponse::class, 'Google_Service_Datastore_AllocateIdsResponse');
