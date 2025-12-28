<?php


namespace Google\Service\Analytics;

class GaDataDataTable extends \Google\Collection
{
  protected $collection_key = 'rows';
  protected $colsType = GaDataDataTableCols::class;
  protected $colsDataType = 'array';
  protected $rowsType = GaDataDataTableRows::class;
  protected $rowsDataType = 'array';

  
  public function setCols($cols)
  {
    $this->cols = $cols;
  }
  
  public function getCols()
  {
    return $this->cols;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(GaDataDataTable::class, 'Google_Service_Analytics_GaDataDataTable');
