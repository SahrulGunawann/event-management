<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DatabaseTableSpec extends \Google\Model
{
  
  public const TYPE_TABLE_TYPE_UNSPECIFIED = 'TABLE_TYPE_UNSPECIFIED';
  
  public const TYPE_NATIVE = 'NATIVE';
  
  public const TYPE_EXTERNAL = 'EXTERNAL';
  protected $databaseViewSpecType = GoogleCloudDatacatalogV1DatabaseTableSpecDatabaseViewSpec::class;
  protected $databaseViewSpecDataType = '';
  protected $dataplexTableType = GoogleCloudDatacatalogV1DataplexTableSpec::class;
  protected $dataplexTableDataType = '';
  
  public $type;

  
  public function setDatabaseViewSpec(GoogleCloudDatacatalogV1DatabaseTableSpecDatabaseViewSpec $databaseViewSpec)
  {
    $this->databaseViewSpec = $databaseViewSpec;
  }
  
  public function getDatabaseViewSpec()
  {
    return $this->databaseViewSpec;
  }
  
  public function setDataplexTable(GoogleCloudDatacatalogV1DataplexTableSpec $dataplexTable)
  {
    $this->dataplexTable = $dataplexTable;
  }
  
  public function getDataplexTable()
  {
    return $this->dataplexTable;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDatacatalogV1DatabaseTableSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DatabaseTableSpec');
