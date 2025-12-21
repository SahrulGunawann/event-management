<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionImageRAIScores extends \Google\Model
{
  
  public $agileWatermarkDetectionScore;

  public function setAgileWatermarkDetectionScore($agileWatermarkDetectionScore)
  {
    $this->agileWatermarkDetectionScore = $agileWatermarkDetectionScore;
  }
  public function getAgileWatermarkDetectionScore()
  {
    return $this->agileWatermarkDetectionScore;
  }
}


class_alias(CloudAiLargeModelsVisionImageRAIScores::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionImageRAIScores');
