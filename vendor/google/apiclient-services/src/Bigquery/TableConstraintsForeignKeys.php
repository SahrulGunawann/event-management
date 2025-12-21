<?php


namespace Google\Service\Bigquery;

class TableConstraintsForeignKeys extends \Google\Collection
{
  protected $collection_key = 'columnReferences';
  protected $columnReferencesType = TableConstraintsForeignKeysColumnReferences::class;
  protected $columnReferencesDataType = 'array';
  
  public $name;
  protected $referencedTableType = TableConstraintsForeignKeysReferencedTable::class;
  protected $referencedTableDataType = '';

  
  public function setColumnReferences($columnReferences)
  {
    $this->columnReferences = $columnReferences;
  }
  
  public function getColumnReferences()
  {
    return $this->columnReferences;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReferencedTable(TableConstraintsForeignKeysReferencedTable $referencedTable)
  {
    $this->referencedTable = $referencedTable;
  }
  
  public function getReferencedTable()
  {
    return $this->referencedTable;
  }
}


class_alias(TableConstraintsForeignKeys::class, 'Google_Service_Bigquery_TableConstraintsForeignKeys');
