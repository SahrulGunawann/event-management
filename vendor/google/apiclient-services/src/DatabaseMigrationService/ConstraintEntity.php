<?php


namespace Google\Service\DatabaseMigrationService;

class ConstraintEntity extends \Google\Collection
{
  protected $collection_key = 'tableColumns';
  
  public $customFeatures;
  
  public $name;
  
  public $referenceColumns;
  
  public $referenceTable;
  
  public $tableColumns;
  
  public $tableName;
  
  public $type;

  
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
  
  public function setReferenceColumns($referenceColumns)
  {
    $this->referenceColumns = $referenceColumns;
  }
  
  public function getReferenceColumns()
  {
    return $this->referenceColumns;
  }
  
  public function setReferenceTable($referenceTable)
  {
    $this->referenceTable = $referenceTable;
  }
  
  public function getReferenceTable()
  {
    return $this->referenceTable;
  }
  
  public function setTableColumns($tableColumns)
  {
    $this->tableColumns = $tableColumns;
  }
  
  public function getTableColumns()
  {
    return $this->tableColumns;
  }
  
  public function setTableName($tableName)
  {
    $this->tableName = $tableName;
  }
  
  public function getTableName()
  {
    return $this->tableName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ConstraintEntity::class, 'Google_Service_DatabaseMigrationService_ConstraintEntity');
