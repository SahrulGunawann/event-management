<?php


namespace Google\Service\Logging;

class RecentQuery extends \Google\Model
{
  
  public $lastRunTime;
  protected $loggingQueryType = LoggingQuery::class;
  protected $loggingQueryDataType = '';
  
  public $name;
  protected $opsAnalyticsQueryType = OpsAnalyticsQuery::class;
  protected $opsAnalyticsQueryDataType = '';

  
  public function setLastRunTime($lastRunTime)
  {
    $this->lastRunTime = $lastRunTime;
  }
  
  public function getLastRunTime()
  {
    return $this->lastRunTime;
  }
  
  public function setLoggingQuery(LoggingQuery $loggingQuery)
  {
    $this->loggingQuery = $loggingQuery;
  }
  
  public function getLoggingQuery()
  {
    return $this->loggingQuery;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOpsAnalyticsQuery(OpsAnalyticsQuery $opsAnalyticsQuery)
  {
    $this->opsAnalyticsQuery = $opsAnalyticsQuery;
  }
  
  public function getOpsAnalyticsQuery()
  {
    return $this->opsAnalyticsQuery;
  }
}


class_alias(RecentQuery::class, 'Google_Service_Logging_RecentQuery');
