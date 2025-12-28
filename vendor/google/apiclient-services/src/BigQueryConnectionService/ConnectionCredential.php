<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectionCredential extends \Google\Model
{
  
  public $cloudSql;
  protected $cloudSqlType = CloudSqlCredential::class;
  protected $cloudSqlDataType = '';

  
  public function setCloudSql(CloudSqlCredential $cloudSql)
  {
    $this->cloudSql = $cloudSql;
  }
  
  public function getCloudSql()
  {
    return $this->cloudSql;
  }
}


class_alias(ConnectionCredential::class, 'Google_Service_BigQueryConnectionService_ConnectionCredential');
