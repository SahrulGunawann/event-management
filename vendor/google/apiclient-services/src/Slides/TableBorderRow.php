<?php


namespace Google\Service\Slides;

class TableBorderRow extends \Google\Collection
{
  protected $collection_key = 'tableBorderCells';
  protected $tableBorderCellsType = TableBorderCell::class;
  protected $tableBorderCellsDataType = 'array';

  
  public function setTableBorderCells($tableBorderCells)
  {
    $this->tableBorderCells = $tableBorderCells;
  }
  
  public function getTableBorderCells()
  {
    return $this->tableBorderCells;
  }
}


class_alias(TableBorderRow::class, 'Google_Service_Slides_TableBorderRow');
