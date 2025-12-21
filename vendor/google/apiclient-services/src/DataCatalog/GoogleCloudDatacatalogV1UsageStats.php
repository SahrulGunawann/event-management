<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1UsageStats extends \Google\Model
{
  
  public $totalCancellations;
  
  public $totalCompletions;
  
  public $totalExecutionTimeForCompletionsMillis;
  
  public $totalFailures;

  
  public function setTotalCancellations($totalCancellations)
  {
    $this->totalCancellations = $totalCancellations;
  }
  
  public function getTotalCancellations()
  {
    return $this->totalCancellations;
  }
  
  public function setTotalCompletions($totalCompletions)
  {
    $this->totalCompletions = $totalCompletions;
  }
  
  public function getTotalCompletions()
  {
    return $this->totalCompletions;
  }
  
  public function setTotalExecutionTimeForCompletionsMillis($totalExecutionTimeForCompletionsMillis)
  {
    $this->totalExecutionTimeForCompletionsMillis = $totalExecutionTimeForCompletionsMillis;
  }
  
  public function getTotalExecutionTimeForCompletionsMillis()
  {
    return $this->totalExecutionTimeForCompletionsMillis;
  }
  
  public function setTotalFailures($totalFailures)
  {
    $this->totalFailures = $totalFailures;
  }
  
  public function getTotalFailures()
  {
    return $this->totalFailures;
  }
}


class_alias(GoogleCloudDatacatalogV1UsageStats::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1UsageStats');
