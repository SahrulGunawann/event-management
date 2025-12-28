<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SummaryMetrics extends \Google\Model
{
  
  public $failedItems;
  
  public $metrics;
  
  public $totalItems;

  
  public function setFailedItems($failedItems)
  {
    $this->failedItems = $failedItems;
  }
  
  public function getFailedItems()
  {
    return $this->failedItems;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setTotalItems($totalItems)
  {
    $this->totalItems = $totalItems;
  }
  
  public function getTotalItems()
  {
    return $this->totalItems;
  }
}


class_alias(GoogleCloudAiplatformV1SummaryMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SummaryMetrics');
