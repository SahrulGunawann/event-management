<?php


namespace Google\Service\Slides;

class TableRow extends \Google\Collection
{
  protected $collection_key = 'tableCells';
  protected $rowHeightType = Dimension::class;
  protected $rowHeightDataType = '';
  protected $tableCellsType = TableCell::class;
  protected $tableCellsDataType = 'array';
  protected $tableRowPropertiesType = TableRowProperties::class;
  protected $tableRowPropertiesDataType = '';

  
  public function setRowHeight(Dimension $rowHeight)
  {
    $this->rowHeight = $rowHeight;
  }
  
  public function getRowHeight()
  {
    return $this->rowHeight;
  }
  
  public function setTableCells($tableCells)
  {
    $this->tableCells = $tableCells;
  }
  
  public function getTableCells()
  {
    return $this->tableCells;
  }
  
  public function setTableRowProperties(TableRowProperties $tableRowProperties)
  {
    $this->tableRowProperties = $tableRowProperties;
  }
  
  public function getTableRowProperties()
  {
    return $this->tableRowProperties;
  }
}


class_alias(TableRow::class, 'Google_Service_Slides_TableRow');
