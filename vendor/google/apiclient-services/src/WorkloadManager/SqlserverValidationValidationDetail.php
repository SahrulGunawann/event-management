<?php


namespace Google\Service\WorkloadManager;

class SqlserverValidationValidationDetail extends \Google\Collection
{
  
  public const TYPE_SQLSERVER_VALIDATION_TYPE_UNSPECIFIED = 'SQLSERVER_VALIDATION_TYPE_UNSPECIFIED';
  
  public const TYPE_OS = 'OS';
  
  public const TYPE_DB_LOG_DISK_SEPARATION = 'DB_LOG_DISK_SEPARATION';
  
  public const TYPE_DB_MAX_PARALLELISM = 'DB_MAX_PARALLELISM';
  
  public const TYPE_DB_CXPACKET_WAITS = 'DB_CXPACKET_WAITS';
  
  public const TYPE_DB_TRANSACTION_LOG_HANDLING = 'DB_TRANSACTION_LOG_HANDLING';
  
  public const TYPE_DB_VIRTUAL_LOG_FILE_COUNT = 'DB_VIRTUAL_LOG_FILE_COUNT';
  
  public const TYPE_DB_BUFFER_POOL_EXTENSION = 'DB_BUFFER_POOL_EXTENSION';
  
  public const TYPE_DB_MAX_SERVER_MEMORY = 'DB_MAX_SERVER_MEMORY';
  
  public const TYPE_INSTANCE_METRICS = 'INSTANCE_METRICS';
  
  public const TYPE_DB_INDEX_FRAGMENTATION = 'DB_INDEX_FRAGMENTATION';
  
  public const TYPE_DB_TABLE_INDEX_COMPRESSION = 'DB_TABLE_INDEX_COMPRESSION';
  
  public const TYPE_DB_BACKUP_POLICY = 'DB_BACKUP_POLICY';
  protected $collection_key = 'details';
  protected $detailsType = SqlserverValidationDetails::class;
  protected $detailsDataType = 'array';
  
  public $type;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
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


class_alias(SqlserverValidationValidationDetail::class, 'Google_Service_WorkloadManager_SqlserverValidationValidationDetail');
