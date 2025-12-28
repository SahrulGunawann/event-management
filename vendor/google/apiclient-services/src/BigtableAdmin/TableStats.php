<?php


namespace Google\Service\BigtableAdmin;

class TableStats extends \Google\Model
{
  
  public $averageCellsPerColumn;
  
  public $averageColumnsPerRow;
  
  public $logicalDataBytes;
  
  public $rowCount;

  public function setAverageCellsPerColumn($averageCellsPerColumn)
  {
    $this->averageCellsPerColumn = $averageCellsPerColumn;
  }
  public function getAverageCellsPerColumn()
  {
    return $this->averageCellsPerColumn;
  }
  public function setAverageColumnsPerRow($averageColumnsPerRow)
  {
    $this->averageColumnsPerRow = $averageColumnsPerRow;
  }
  public function getAverageColumnsPerRow()
  {
    return $this->averageColumnsPerRow;
  }
  
  public function setLogicalDataBytes($logicalDataBytes)
  {
    $this->logicalDataBytes = $logicalDataBytes;
  }
  
  public function getLogicalDataBytes()
  {
    return $this->logicalDataBytes;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
}


class_alias(TableStats::class, 'Google_Service_BigtableAdmin_TableStats');
