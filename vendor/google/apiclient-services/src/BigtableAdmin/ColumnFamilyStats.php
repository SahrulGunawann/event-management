<?php


namespace Google\Service\BigtableAdmin;

class ColumnFamilyStats extends \Google\Model
{
  
  public $averageCellsPerColumn;
  
  public $averageColumnsPerRow;
  
  public $logicalDataBytes;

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
}


class_alias(ColumnFamilyStats::class, 'Google_Service_BigtableAdmin_ColumnFamilyStats');
