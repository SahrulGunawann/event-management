<?php


namespace Google\Service\Docs;

class Table extends \Google\Collection
{
  protected $collection_key = 'tableRows';
  
  public $columns;
  
  public $rows;
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionIds;
  protected $tableRowsType = TableRow::class;
  protected $tableRowsDataType = 'array';
  protected $tableStyleType = TableStyle::class;
  protected $tableStyleDataType = '';

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setSuggestedDeletionIds($suggestedDeletionIds)
  {
    $this->suggestedDeletionIds = $suggestedDeletionIds;
  }
  
  public function getSuggestedDeletionIds()
  {
    return $this->suggestedDeletionIds;
  }
  
  public function setSuggestedInsertionIds($suggestedInsertionIds)
  {
    $this->suggestedInsertionIds = $suggestedInsertionIds;
  }
  
  public function getSuggestedInsertionIds()
  {
    return $this->suggestedInsertionIds;
  }
  
  public function setTableRows($tableRows)
  {
    $this->tableRows = $tableRows;
  }
  
  public function getTableRows()
  {
    return $this->tableRows;
  }
  
  public function setTableStyle(TableStyle $tableStyle)
  {
    $this->tableStyle = $tableStyle;
  }
  
  public function getTableStyle()
  {
    return $this->tableStyle;
  }
}


class_alias(Table::class, 'Google_Service_Docs_Table');
