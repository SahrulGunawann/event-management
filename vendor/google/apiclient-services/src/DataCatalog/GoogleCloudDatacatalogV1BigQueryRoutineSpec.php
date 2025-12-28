<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1BigQueryRoutineSpec extends \Google\Collection
{
  protected $collection_key = 'importedLibraries';
  
  public $importedLibraries;

  
  public function setImportedLibraries($importedLibraries)
  {
    $this->importedLibraries = $importedLibraries;
  }
  
  public function getImportedLibraries()
  {
    return $this->importedLibraries;
  }
}


class_alias(GoogleCloudDatacatalogV1BigQueryRoutineSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1BigQueryRoutineSpec');
