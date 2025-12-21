<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1CsvCsvRow extends \Google\Collection
{
  protected $collection_key = 'entries';
  
  public $entries;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(GoogleCloudAdvisorynotificationsV1CsvCsvRow::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1CsvCsvRow');
