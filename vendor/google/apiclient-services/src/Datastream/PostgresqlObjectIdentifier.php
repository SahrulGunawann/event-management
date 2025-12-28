<?php


namespace Google\Service\Datastream;

class PostgresqlObjectIdentifier extends \Google\Model
{
  
  public $schema;
  
  public $table;

  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(PostgresqlObjectIdentifier::class, 'Google_Service_Datastream_PostgresqlObjectIdentifier');
