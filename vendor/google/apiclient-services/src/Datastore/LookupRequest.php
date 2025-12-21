<?php


namespace Google\Service\Datastore;

class LookupRequest extends \Google\Collection
{
  protected $collection_key = 'keys';
  
  public $databaseId;
  protected $keysType = Key::class;
  protected $keysDataType = 'array';
  protected $propertyMaskType = PropertyMask::class;
  protected $propertyMaskDataType = '';
  protected $readOptionsType = ReadOptions::class;
  protected $readOptionsDataType = '';

  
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
  
  public function setPropertyMask(PropertyMask $propertyMask)
  {
    $this->propertyMask = $propertyMask;
  }
  
  public function getPropertyMask()
  {
    return $this->propertyMask;
  }
  
  public function setReadOptions(ReadOptions $readOptions)
  {
    $this->readOptions = $readOptions;
  }
  
  public function getReadOptions()
  {
    return $this->readOptions;
  }
}


class_alias(LookupRequest::class, 'Google_Service_Datastore_LookupRequest');
