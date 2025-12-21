<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EntityCompatibilityStatus extends \Google\Model
{
  protected $bigqueryType = GoogleCloudDataplexV1EntityCompatibilityStatusCompatibility::class;
  protected $bigqueryDataType = '';
  protected $hiveMetastoreType = GoogleCloudDataplexV1EntityCompatibilityStatusCompatibility::class;
  protected $hiveMetastoreDataType = '';

  
  public function setBigquery(GoogleCloudDataplexV1EntityCompatibilityStatusCompatibility $bigquery)
  {
    $this->bigquery = $bigquery;
  }
  
  public function getBigquery()
  {
    return $this->bigquery;
  }
  
  public function setHiveMetastore(GoogleCloudDataplexV1EntityCompatibilityStatusCompatibility $hiveMetastore)
  {
    $this->hiveMetastore = $hiveMetastore;
  }
  
  public function getHiveMetastore()
  {
    return $this->hiveMetastore;
  }
}


class_alias(GoogleCloudDataplexV1EntityCompatibilityStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntityCompatibilityStatus');
