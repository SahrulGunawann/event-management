<?php


namespace Google\Service\Sheets;

class BatchGetValuesResponse extends \Google\Collection
{
  protected $collection_key = 'valueRanges';
  
  public $spreadsheetId;
  protected $valueRangesType = ValueRange::class;
  protected $valueRangesDataType = 'array';

  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
  }
  
  public function setValueRanges($valueRanges)
  {
    $this->valueRanges = $valueRanges;
  }
  
  public function getValueRanges()
  {
    return $this->valueRanges;
  }
}


class_alias(BatchGetValuesResponse::class, 'Google_Service_Sheets_BatchGetValuesResponse');
