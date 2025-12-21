<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualitySpecPostScanActionsScoreThresholdTrigger extends \Google\Model
{
  
  public $scoreThreshold;

  
  public function setScoreThreshold($scoreThreshold)
  {
    $this->scoreThreshold = $scoreThreshold;
  }
  
  public function getScoreThreshold()
  {
    return $this->scoreThreshold;
  }
}


class_alias(GoogleCloudDataplexV1DataQualitySpecPostScanActionsScoreThresholdTrigger::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualitySpecPostScanActionsScoreThresholdTrigger');
