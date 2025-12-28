<?php


namespace Google\Service\SQLAdmin;

class ImportContextSqlImportOptions extends \Google\Model
{
  
  public $parallel;
  protected $postgresImportOptionsType = ImportContextSqlImportOptionsPostgresImportOptions::class;
  protected $postgresImportOptionsDataType = '';
  
  public $threads;

  
  public function setParallel($parallel)
  {
    $this->parallel = $parallel;
  }
  
  public function getParallel()
  {
    return $this->parallel;
  }
  
  public function setPostgresImportOptions(ImportContextSqlImportOptionsPostgresImportOptions $postgresImportOptions)
  {
    $this->postgresImportOptions = $postgresImportOptions;
  }
  
  public function getPostgresImportOptions()
  {
    return $this->postgresImportOptions;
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


class_alias(ImportContextSqlImportOptions::class, 'Google_Service_SQLAdmin_ImportContextSqlImportOptions');
