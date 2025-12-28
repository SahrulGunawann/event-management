<?php


namespace Google\Service\Script;

class Metrics extends \Google\Collection
{
  protected $collection_key = 'totalExecutions';
  protected $activeUsersType = MetricsValue::class;
  protected $activeUsersDataType = 'array';
  protected $failedExecutionsType = MetricsValue::class;
  protected $failedExecutionsDataType = 'array';
  protected $totalExecutionsType = MetricsValue::class;
  protected $totalExecutionsDataType = 'array';

  
  public function setActiveUsers($activeUsers)
  {
    $this->activeUsers = $activeUsers;
  }
  
  public function getActiveUsers()
  {
    return $this->activeUsers;
  }
  
  public function setFailedExecutions($failedExecutions)
  {
    $this->failedExecutions = $failedExecutions;
  }
  
  public function getFailedExecutions()
  {
    return $this->failedExecutions;
  }
  
  public function setTotalExecutions($totalExecutions)
  {
    $this->totalExecutions = $totalExecutions;
  }
  
  public function getTotalExecutions()
  {
    return $this->totalExecutions;
  }
}


class_alias(Metrics::class, 'Google_Service_Script_Metrics');
