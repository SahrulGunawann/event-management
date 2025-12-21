<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1BigQueryTableSpec extends \Google\Model
{
  public $tableSourceType;
  protected $tableSpecType = GoogleCloudDatacatalogV1beta1TableSpec::class;
  protected $tableSpecDataType = '';
  protected $viewSpecType = GoogleCloudDatacatalogV1beta1ViewSpec::class;
  protected $viewSpecDataType = '';

  public function setTableSourceType($tableSourceType)
  {
    $this->tableSourceType = $tableSourceType;
  }
  public function getTableSourceType()
  {
    return $this->tableSourceType;
  }
  
  public function setTableSpec(GoogleCloudDatacatalogV1beta1TableSpec $tableSpec)
  {
    $this->tableSpec = $tableSpec;
  }
  
  public function getTableSpec()
  {
    return $this->tableSpec;
  }
  
  public function setViewSpec(GoogleCloudDatacatalogV1beta1ViewSpec $viewSpec)
  {
    $this->viewSpec = $viewSpec;
  }
  
  public function getViewSpec()
  {
    return $this->viewSpec;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1BigQueryTableSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1BigQueryTableSpec');
