<?php


namespace Google\Service\Sheets;

class UpdateValuesByDataFilterResponse extends \Google\Model
{
  protected $dataFilterType = DataFilter::class;
  protected $dataFilterDataType = '';
  
  public $updatedCells;
  
  public $updatedColumns;
  protected $updatedDataType = ValueRange::class;
  protected $updatedDataDataType = '';
  
  public $updatedRange;
  
  public $updatedRows;

  
  public function setDataFilter(DataFilter $dataFilter)
  {
    $this->dataFilter = $dataFilter;
  }
  
  public function getDataFilter()
  {
    return $this->dataFilter;
  }
  
  public function setUpdatedCells($updatedCells)
  {
    $this->updatedCells = $updatedCells;
  }
  
  public function getUpdatedCells()
  {
    return $this->updatedCells;
  }
  
  public function setUpdatedColumns($updatedColumns)
  {
    $this->updatedColumns = $updatedColumns;
  }
  
  public function getUpdatedColumns()
  {
    return $this->updatedColumns;
  }
  
  public function setUpdatedData(ValueRange $updatedData)
  {
    $this->updatedData = $updatedData;
  }
  
  public function getUpdatedData()
  {
    return $this->updatedData;
  }
  
  public function setUpdatedRange($updatedRange)
  {
    $this->updatedRange = $updatedRange;
  }
  
  public function getUpdatedRange()
  {
    return $this->updatedRange;
  }
  
  public function setUpdatedRows($updatedRows)
  {
    $this->updatedRows = $updatedRows;
  }
  
  public function getUpdatedRows()
  {
    return $this->updatedRows;
  }
}


class_alias(UpdateValuesByDataFilterResponse::class, 'Google_Service_Sheets_UpdateValuesByDataFilterResponse');
