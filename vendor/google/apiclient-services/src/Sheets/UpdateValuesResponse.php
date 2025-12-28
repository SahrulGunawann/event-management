<?php


namespace Google\Service\Sheets;

class UpdateValuesResponse extends \Google\Model
{
  
  public $spreadsheetId;
  
  public $updatedCells;
  
  public $updatedColumns;
  protected $updatedDataType = ValueRange::class;
  protected $updatedDataDataType = '';
  
  public $updatedRange;
  
  public $updatedRows;

  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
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


class_alias(UpdateValuesResponse::class, 'Google_Service_Sheets_UpdateValuesResponse');
