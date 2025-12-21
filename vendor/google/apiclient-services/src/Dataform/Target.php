<?php


namespace Google\Service\Dataform;

class Target extends \Google\Model
{
  
  public $database;
  
  public $name;
  
  public $schema;

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(Target::class, 'Google_Service_Dataform_Target');
