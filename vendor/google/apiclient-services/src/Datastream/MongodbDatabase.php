<?php


namespace Google\Service\Datastream;

class MongodbDatabase extends \Google\Collection
{
  protected $collection_key = 'collections';
  protected $collectionsType = MongodbCollection::class;
  protected $collectionsDataType = 'array';
  
  public $database;

  
  public function setCollections($collections)
  {
    $this->collections = $collections;
  }
  
  public function getCollections()
  {
    return $this->collections;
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


class_alias(MongodbDatabase::class, 'Google_Service_Datastream_MongodbDatabase');
