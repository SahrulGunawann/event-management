<?php


namespace Google\Service\Datastream;

class SqlServerSourceConfig extends \Google\Model
{
  protected $changeTablesType = SqlServerChangeTables::class;
  protected $changeTablesDataType = '';
  protected $excludeObjectsType = SqlServerRdbms::class;
  protected $excludeObjectsDataType = '';
  protected $includeObjectsType = SqlServerRdbms::class;
  protected $includeObjectsDataType = '';
  
  public $maxConcurrentBackfillTasks;
  
  public $maxConcurrentCdcTasks;
  protected $transactionLogsType = SqlServerTransactionLogs::class;
  protected $transactionLogsDataType = '';

  
  public function setChangeTables(SqlServerChangeTables $changeTables)
  {
    $this->changeTables = $changeTables;
  }
  
  public function getChangeTables()
  {
    return $this->changeTables;
  }
  
  public function setExcludeObjects(SqlServerRdbms $excludeObjects)
  {
    $this->excludeObjects = $excludeObjects;
  }
  
  public function getExcludeObjects()
  {
    return $this->excludeObjects;
  }
  
  public function setIncludeObjects(SqlServerRdbms $includeObjects)
  {
    $this->includeObjects = $includeObjects;
  }
  
  public function getIncludeObjects()
  {
    return $this->includeObjects;
  }
  
  public function setMaxConcurrentBackfillTasks($maxConcurrentBackfillTasks)
  {
    $this->maxConcurrentBackfillTasks = $maxConcurrentBackfillTasks;
  }
  
  public function getMaxConcurrentBackfillTasks()
  {
    return $this->maxConcurrentBackfillTasks;
  }
  
  public function setMaxConcurrentCdcTasks($maxConcurrentCdcTasks)
  {
    $this->maxConcurrentCdcTasks = $maxConcurrentCdcTasks;
  }
  
  public function getMaxConcurrentCdcTasks()
  {
    return $this->maxConcurrentCdcTasks;
  }
  
  public function setTransactionLogs(SqlServerTransactionLogs $transactionLogs)
  {
    $this->transactionLogs = $transactionLogs;
  }
  
  public function getTransactionLogs()
  {
    return $this->transactionLogs;
  }
}


class_alias(SqlServerSourceConfig::class, 'Google_Service_Datastream_SqlServerSourceConfig');
