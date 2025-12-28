<?php


namespace Google\Service\Bigquery;

class MaterializedViewDefinition extends \Google\Model
{
  
  public $allowNonIncrementalDefinition;
  
  public $enableRefresh;
  
  public $lastRefreshTime;
  
  public $maxStaleness;
  
  public $query;
  
  public $refreshIntervalMs;

  
  public function setAllowNonIncrementalDefinition($allowNonIncrementalDefinition)
  {
    $this->allowNonIncrementalDefinition = $allowNonIncrementalDefinition;
  }
  
  public function getAllowNonIncrementalDefinition()
  {
    return $this->allowNonIncrementalDefinition;
  }
  
  public function setEnableRefresh($enableRefresh)
  {
    $this->enableRefresh = $enableRefresh;
  }
  
  public function getEnableRefresh()
  {
    return $this->enableRefresh;
  }
  
  public function setLastRefreshTime($lastRefreshTime)
  {
    $this->lastRefreshTime = $lastRefreshTime;
  }
  
  public function getLastRefreshTime()
  {
    return $this->lastRefreshTime;
  }
  
  public function setMaxStaleness($maxStaleness)
  {
    $this->maxStaleness = $maxStaleness;
  }
  
  public function getMaxStaleness()
  {
    return $this->maxStaleness;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setRefreshIntervalMs($refreshIntervalMs)
  {
    $this->refreshIntervalMs = $refreshIntervalMs;
  }
  
  public function getRefreshIntervalMs()
  {
    return $this->refreshIntervalMs;
  }
}


class_alias(MaterializedViewDefinition::class, 'Google_Service_Bigquery_MaterializedViewDefinition');
