<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1BigQueryConnectionSpec extends \Google\Model
{
  
  public const CONNECTION_TYPE_CONNECTION_TYPE_UNSPECIFIED = 'CONNECTION_TYPE_UNSPECIFIED';
  
  public const CONNECTION_TYPE_CLOUD_SQL = 'CLOUD_SQL';
  protected $cloudSqlType = GoogleCloudDatacatalogV1CloudSqlBigQueryConnectionSpec::class;
  protected $cloudSqlDataType = '';
  
  public $connectionType;
  
  public $hasCredential;

  
  public function setCloudSql(GoogleCloudDatacatalogV1CloudSqlBigQueryConnectionSpec $cloudSql)
  {
    $this->cloudSql = $cloudSql;
  }
  
  public function getCloudSql()
  {
    return $this->cloudSql;
  }
  
  public function setConnectionType($connectionType)
  {
    $this->connectionType = $connectionType;
  }
  
  public function getConnectionType()
  {
    return $this->connectionType;
  }
  
  public function setHasCredential($hasCredential)
  {
    $this->hasCredential = $hasCredential;
  }
  
  public function getHasCredential()
  {
    return $this->hasCredential;
  }
}


class_alias(GoogleCloudDatacatalogV1BigQueryConnectionSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1BigQueryConnectionSpec');
