<?php


namespace Google\Service\Bigquery;

class TableConstraints extends \Google\Collection
{
  protected $collection_key = 'foreignKeys';
  protected $foreignKeysType = TableConstraintsForeignKeys::class;
  protected $foreignKeysDataType = 'array';
  protected $primaryKeyType = TableConstraintsPrimaryKey::class;
  protected $primaryKeyDataType = '';

  
  public function setForeignKeys($foreignKeys)
  {
    $this->foreignKeys = $foreignKeys;
  }
  
  public function getForeignKeys()
  {
    return $this->foreignKeys;
  }
  
  public function setPrimaryKey(TableConstraintsPrimaryKey $primaryKey)
  {
    $this->primaryKey = $primaryKey;
  }
  
  public function getPrimaryKey()
  {
    return $this->primaryKey;
  }
}


class_alias(TableConstraints::class, 'Google_Service_Bigquery_TableConstraints');
