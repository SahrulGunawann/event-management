<?php


namespace Google\Service\Sheets;

class BatchUpdateValuesByDataFilterResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = UpdateValuesByDataFilterResponse::class;
  protected $responsesDataType = 'array';
  
  public $spreadsheetId;
  
  public $totalUpdatedCells;
  
  public $totalUpdatedColumns;
  
  public $totalUpdatedRows;
  
  public $totalUpdatedSheets;

  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
  }
  
  public function setTotalUpdatedCells($totalUpdatedCells)
  {
    $this->totalUpdatedCells = $totalUpdatedCells;
  }
  
  public function getTotalUpdatedCells()
  {
    return $this->totalUpdatedCells;
  }
  
  public function setTotalUpdatedColumns($totalUpdatedColumns)
  {
    $this->totalUpdatedColumns = $totalUpdatedColumns;
  }
  
  public function getTotalUpdatedColumns()
  {
    return $this->totalUpdatedColumns;
  }
  
  public function setTotalUpdatedRows($totalUpdatedRows)
  {
    $this->totalUpdatedRows = $totalUpdatedRows;
  }
  
  public function getTotalUpdatedRows()
  {
    return $this->totalUpdatedRows;
  }
  
  public function setTotalUpdatedSheets($totalUpdatedSheets)
  {
    $this->totalUpdatedSheets = $totalUpdatedSheets;
  }
  
  public function getTotalUpdatedSheets()
  {
    return $this->totalUpdatedSheets;
  }
}


class_alias(BatchUpdateValuesByDataFilterResponse::class, 'Google_Service_Sheets_BatchUpdateValuesByDataFilterResponse');
