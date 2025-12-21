<?php


namespace Google\Service\Datastream;

class MongodbObjectIdentifier extends \Google\Model
{
  
  public $collection;
  
  public $database;

  
  public function setCollection($collection)
  {
    $this->collection = $collection;
  }
  
  public function getCollection()
  {
    return $this->collection;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
}


class_alias(MongodbObjectIdentifier::class, 'Google_Service_Datastream_MongodbObjectIdentifier');
