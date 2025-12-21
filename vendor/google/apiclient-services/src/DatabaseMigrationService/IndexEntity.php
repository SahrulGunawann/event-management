<?php


namespace Google\Service\DatabaseMigrationService;

class IndexEntity extends \Google\Collection
{
  protected $collection_key = 'tableColumnsDescending';
  
  public $customFeatures;
  
  public $name;
  
  public $tableColumns;
  
  public $tableColumnsDescending;
  
  public $type;
  
  public $unique;

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTableColumns($tableColumns)
  {
    $this->tableColumns = $tableColumns;
  }
  
  public function getTableColumns()
  {
    return $this->tableColumns;
  }
  
  public function setTableColumnsDescending($tableColumnsDescending)
  {
    $this->tableColumnsDescending = $tableColumnsDescending;
  }
  
  public function getTableColumnsDescending()
  {
    return $this->tableColumnsDescending;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUnique($unique)
  {
    $this->unique = $unique;
  }
  
  public function getUnique()
  {
    return $this->unique;
  }
}


class_alias(IndexEntity::class, 'Google_Service_DatabaseMigrationService_IndexEntity');
