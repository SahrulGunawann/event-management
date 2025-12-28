<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DataplexTableSpec extends \Google\Collection
{
  protected $collection_key = 'externalTables';
  protected $dataplexSpecType = GoogleCloudDatacatalogV1DataplexSpec::class;
  protected $dataplexSpecDataType = '';
  protected $externalTablesType = GoogleCloudDatacatalogV1DataplexExternalTable::class;
  protected $externalTablesDataType = 'array';
  
  public $userManaged;

  
  public function setDataplexSpec(GoogleCloudDatacatalogV1DataplexSpec $dataplexSpec)
  {
    $this->dataplexSpec = $dataplexSpec;
  }
  
  public function getDataplexSpec()
  {
    return $this->dataplexSpec;
  }
  
  public function setExternalTables($externalTables)
  {
    $this->externalTables = $externalTables;
  }
  
  public function getExternalTables()
  {
    return $this->externalTables;
  }
  
  public function setUserManaged($userManaged)
  {
    $this->userManaged = $userManaged;
  }
  
  public function getUserManaged()
  {
    return $this->userManaged;
  }
}


class_alias(GoogleCloudDatacatalogV1DataplexTableSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DataplexTableSpec');
