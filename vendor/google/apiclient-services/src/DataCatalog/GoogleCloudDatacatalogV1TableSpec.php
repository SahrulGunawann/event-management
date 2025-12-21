<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1TableSpec extends \Google\Model
{
  
  public $groupedEntry;

  
  public function setGroupedEntry($groupedEntry)
  {
    $this->groupedEntry = $groupedEntry;
  }
  
  public function getGroupedEntry()
  {
    return $this->groupedEntry;
  }
}


class_alias(GoogleCloudDatacatalogV1TableSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1TableSpec');
