<?php


namespace Google\Service\Datastore;

class Entity extends \Google\Model
{
  protected $keyType = Key::class;
  protected $keyDataType = '';
  protected $propertiesType = Value::class;
  protected $propertiesDataType = 'map';

  
  public function setKey(Key $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(Entity::class, 'Google_Service_Datastore_Entity');
