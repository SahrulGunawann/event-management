<?php


namespace Google\Service\SQLAdmin;

class ExportContextSqlExportOptions extends \Google\Collection
{
  protected $collection_key = 'tables';
  protected $mysqlExportOptionsType = ExportContextSqlExportOptionsMysqlExportOptions::class;
  protected $mysqlExportOptionsDataType = '';
  
  public $parallel;
  protected $postgresExportOptionsType = ExportContextSqlExportOptionsPostgresExportOptions::class;
  protected $postgresExportOptionsDataType = '';
  
  public $schemaOnly;
  
  public $tables;
  
  public $threads;

  
  public function setMysqlExportOptions(ExportContextSqlExportOptionsMysqlExportOptions $mysqlExportOptions)
  {
    $this->mysqlExportOptions = $mysqlExportOptions;
  }
  
  public function getMysqlExportOptions()
  {
    return $this->mysqlExportOptions;
  }
  
  public function setParallel($parallel)
  {
    $this->parallel = $parallel;
  }
  
  public function getParallel()
  {
    return $this->parallel;
  }
  
  public function setPostgresExportOptions(ExportContextSqlExportOptionsPostgresExportOptions $postgresExportOptions)
  {
    $this->postgresExportOptions = $postgresExportOptions;
  }
  
  public function getPostgresExportOptions()
  {
    return $this->postgresExportOptions;
  }
  
  public function setSchemaOnly($schemaOnly)
  {
    $this->schemaOnly = $schemaOnly;
  }
  
  public function getSchemaOnly()
  {
    return $this->schemaOnly;
  }
  
  public function setTables($tables)
  {
    $this->tables = $tables;
  }
  
  public function getTables()
  {
    return $this->tables;
  }
  
  public function setThreads($threads)
  {
    $this->threads = $threads;
  }
  
  public function getThreads()
  {
    return $this->threads;
  }
}


class_alias(ExportContextSqlExportOptions::class, 'Google_Service_SQLAdmin_ExportContextSqlExportOptions');
