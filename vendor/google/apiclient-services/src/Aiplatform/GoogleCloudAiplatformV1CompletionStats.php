<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CompletionStats extends \Google\Model
{
  
  public $failedCount;
  
  public $incompleteCount;
  
  public $successfulCount;
  
  public $successfulForecastPointCount;

  
  public function setFailedCount($failedCount)
  {
    $this->failedCount = $failedCount;
  }
  
  public function getFailedCount()
  {
    return $this->failedCount;
  }
  
  public function setIncompleteCount($incompleteCount)
  {
    $this->incompleteCount = $incompleteCount;
  }
  
  public function getIncompleteCount()
  {
    return $this->incompleteCount;
  }
  
  public function setSuccessfulCount($successfulCount)
  {
    $this->successfulCount = $successfulCount;
  }
  
  public function getSuccessfulCount()
  {
    return $this->successfulCount;
  }
  
  public function setSuccessfulForecastPointCount($successfulForecastPointCount)
  {
    $this->successfulForecastPointCount = $successfulForecastPointCount;
  }
  
  public function getSuccessfulForecastPointCount()
  {
    return $this->successfulForecastPointCount;
  }
}


class_alias(GoogleCloudAiplatformV1CompletionStats::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CompletionStats');
