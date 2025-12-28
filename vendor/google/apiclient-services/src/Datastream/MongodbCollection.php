<?php


namespace Google\Service\Datastream;

class MongodbCollection extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $collection;
  protected $fieldsType = MongodbField::class;
  protected $fieldsDataType = 'array';

  
  public function setCollection($collection)
  {
    $this->collection = $collection;
  }
  
  public function getCollection()
  {
    return $this->collection;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(MongodbCollection::class, 'Google_Service_Datastream_MongodbCollection');
