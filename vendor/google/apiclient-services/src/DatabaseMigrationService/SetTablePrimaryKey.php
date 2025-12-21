<?php


namespace Google\Service\DatabaseMigrationService;

class SetTablePrimaryKey extends \Google\Collection
{
  protected $collection_key = 'primaryKeyColumns';
  
  public $primaryKey;
  
  public $primaryKeyColumns;

  
  public function setPrimaryKey($primaryKey)
  {
    $this->primaryKey = $primaryKey;
  }
  
  public function getPrimaryKey()
  {
    return $this->primaryKey;
  }
  
  public function setPrimaryKeyColumns($primaryKeyColumns)
  {
    $this->primaryKeyColumns = $primaryKeyColumns;
  }
  
  public function getPrimaryKeyColumns()
  {
    return $this->primaryKeyColumns;
  }
}


class_alias(SetTablePrimaryKey::class, 'Google_Service_DatabaseMigrationService_SetTablePrimaryKey');
