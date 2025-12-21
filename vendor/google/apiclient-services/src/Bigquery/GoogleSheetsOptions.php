<?php


namespace Google\Service\Bigquery;

class GoogleSheetsOptions extends \Google\Model
{
  
  public $range;
  
  public $skipLeadingRows;

  
  public function setRange($range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setSkipLeadingRows($skipLeadingRows)
  {
    $this->skipLeadingRows = $skipLeadingRows;
  }
  
  public function getSkipLeadingRows()
  {
    return $this->skipLeadingRows;
  }
}


class_alias(GoogleSheetsOptions::class, 'Google_Service_Bigquery_GoogleSheetsOptions');
