<?php


namespace Google\Service\CloudAlloyDBAdmin;

class SqlExportOptions extends \Google\Collection
{
  protected $collection_key = 'tables';
  
  public $cleanTargetObjects;
  
  public $ifExistTargetObjects;
  
  public $schemaOnly;
  
  public $tables;

  
  public function setCleanTargetObjects($cleanTargetObjects)
  {
    $this->cleanTargetObjects = $cleanTargetObjects;
  }
  
  public function getCleanTargetObjects()
  {
    return $this->cleanTargetObjects;
  }
  
  public function setIfExistTargetObjects($ifExistTargetObjects)
  {
    $this->ifExistTargetObjects = $ifExistTargetObjects;
  }
  
  public function getIfExistTargetObjects()
  {
    return $this->ifExistTargetObjects;
  }
  
  public function setSchemaOnly($schemaOnly)
  {
    $this->schemaOnly = $schemaOnly;
  }
  
  public function getSchemaOnly()
  {
    return $this->schemaOnly;
  }
  
  public function setTables($tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
}


class_alias(SqlExportOptions::class, 'Google_Service_CloudAlloyDBAdmin_SqlExportOptions');
