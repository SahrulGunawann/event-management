<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DataSourceConnectionSpec extends \Google\Model
{
  protected $bigqueryConnectionSpecType = GoogleCloudDatacatalogV1BigQueryConnectionSpec::class;
  protected $bigqueryConnectionSpecDataType = '';

  
  public function setBigqueryConnectionSpec(GoogleCloudDatacatalogV1BigQueryConnectionSpec $bigqueryConnectionSpec)
  {
    $this->bigqueryConnectionSpec = $bigqueryConnectionSpec;
  }
  
  public function getBigqueryConnectionSpec()
  {
    return $this->bigqueryConnectionSpec;
  }
}


class_alias(GoogleCloudDatacatalogV1DataSourceConnectionSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DataSourceConnectionSpec');
