<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsImageSegmentationEvaluationMetricsConfidenceMetricsEntry extends \Google\Model
{
  
  public $confidenceThreshold;
  protected $confusionMatrixType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrix::class;
  protected $confusionMatrixDataType = '';
  
  public $diceScoreCoefficient;
  
  public $iouScore;
  
  public $precision;
  
  public $recall;

  
  public function setConfidenceThreshold($confidenceThreshold)
  {
    $this->confidenceThreshold = $confidenceThreshold;
  }
  
  public function getConfidenceThreshold()
  {
    return $this->confidenceThreshold;
  }
  
  public function setConfusionMatrix(GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrix $confusionMatrix)
  {
    $this->confusionMatrix = $confusionMatrix;
  }
  
  public function getConfusionMatrix()
  {
    return $this->confusionMatrix;
  }
  
  public function setDiceScoreCoefficient($diceScoreCoefficient)
  {
    $this->diceScoreCoefficient = $diceScoreCoefficient;
  }
  
  public function getDiceScoreCoefficient()
  {
    return $this->diceScoreCoefficient;
  }
  
  public function setIouScore($iouScore)
  {
    $this->iouScore = $iouScore;
  }
  
  public function getIouScore()
  {
    return $this->iouScore;
  }
  
  public function setPrecision($precision)
  {
    $this->precision = $precision;
  }
  
  public function getPrecision()
  {
    return $this->precision;
  }
  
  public function setRecall($recall)
  {
    $this->recall = $recall;
  }
  
  public function getRecall()
  {
    return $this->recall;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsImageSegmentationEvaluationMetricsConfidenceMetricsEntry::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsImageSegmentationEvaluationMetricsConfidenceMetricsEntry');
