<?php


namespace Google\Service\BigQueryConnectionService;

class CloudSpannerProperties extends \Google\Model
{
  
  public $database;
  
  public $databaseRole;
  
  public $maxParallelism;
  
  public $useDataBoost;
  
  public $useParallelism;
  
  public $useServerlessAnalytics;

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDatabaseRole($databaseRole)
  {
    $this->databaseRole = $databaseRole;
  }
  
  public function getDatabaseRole()
  {
    return $this->databaseRole;
  }
  
  public function setMaxParallelism($maxParallelism)
  {
    $this->maxParallelism = $maxParallelism;
  }
  
  public function getMaxParallelism()
  {
    return $this->maxParallelism;
  }
  
  public function setUseDataBoost($useDataBoost)
  {
    $this->useDataBoost = $useDataBoost;
  }
  
  public function getUseDataBoost()
  {
    return $this->useDataBoost;
  }
  
  public function setUseParallelism($useParallelism)
  {
    $this->useParallelism = $useParallelism;
  }
  
  public function getUseParallelism()
  {
    return $this->useParallelism;
  }
  
  public function setUseServerlessAnalytics($useServerlessAnalytics)
  {
    $this->useServerlessAnalytics = $useServerlessAnalytics;
  }
  
  public function getUseServerlessAnalytics()
  {
    return $this->useServerlessAnalytics;
  }
}


class_alias(CloudSpannerProperties::class, 'Google_Service_BigQueryConnectionService_CloudSpannerProperties');
