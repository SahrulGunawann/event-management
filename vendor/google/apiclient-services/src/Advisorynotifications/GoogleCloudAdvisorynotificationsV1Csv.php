<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1Csv extends \Google\Collection
{
  protected $collection_key = 'headers';
  protected $dataRowsType = GoogleCloudAdvisorynotificationsV1CsvCsvRow::class;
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


class_alias(GoogleCloudAdvisorynotificationsV1Csv::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1Csv');
