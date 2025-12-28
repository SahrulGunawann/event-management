<?php


namespace Google\Service\AlertCenter;

class Csv extends \Google\Collection
{
  protected $collection_key = 'headers';
  protected $dataRowsType = CsvRow::class;
  protected $dataRowsDataType = 'array';
  
  public $headers;

  
  public function setDataRows($dataRows)
  {
    $this->dataRows = $dataRows;
  }
  
  public function getDataRows()
  {
    return $this->dataRows;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
}


class_alias(Csv::class, 'Google_Service_AlertCenter_Csv');
