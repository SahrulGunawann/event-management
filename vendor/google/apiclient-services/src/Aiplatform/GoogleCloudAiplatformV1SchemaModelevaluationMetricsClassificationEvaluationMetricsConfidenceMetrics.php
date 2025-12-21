<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsClassificationEvaluationMetricsConfidenceMetrics extends \Google\Model
{
  
  public $confidenceThreshold;
  protected $confusionMatrixType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrix::class;
  protected $confusionMatrixDataType = '';
  
  public $f1Score;
  
  public $f1ScoreAt1;
  
  public $f1ScoreMacro;
  
  public $f1ScoreMicro;
  
  public $falseNegativeCount;
  
  public $falsePositiveCount;
  
  public $falsePositiveRate;
  
  public $falsePositiveRateAt1;
  
  public $maxPredictions;
  
  public $precision;
  
  public $precisionAt1;
  
  public $recall;
  
  public $recallAt1;
  
  public $trueNegativeCount;
  
  public $truePositiveCount;

  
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
  
  public function setF1Score($f1Score)
  {
    $this->f1Score = $f1Score;
  }
  
  public function getF1Score()
  {
    return $this->f1Score;
  }
  
  public function setF1ScoreAt1($f1ScoreAt1)
  {
    $this->f1ScoreAt1 = $f1ScoreAt1;
  }
  
  public function getF1ScoreAt1()
  {
    return $this->f1ScoreAt1;
  }
  
  public function setF1ScoreMacro($f1ScoreMacro)
  {
    $this->f1ScoreMacro = $f1ScoreMacro;
  }
  
  public function getF1ScoreMacro()
  {
    return $this->f1ScoreMacro;
  }
  
  public function setF1ScoreMicro($f1ScoreMicro)
  {
    $this->f1ScoreMicro = $f1ScoreMicro;
  }
  
  public function getF1ScoreMicro()
  {
    return $this->f1ScoreMicro;
  }
  
  public function setFalseNegativeCount($falseNegativeCount)
  {
    $this->falseNegativeCount = $falseNegativeCount;
  }
  
  public function getFalseNegativeCount()
  {
    return $this->falseNegativeCount;
  }
  
  public function setFalsePositiveCount($falsePositiveCount)
  {
    $this->falsePositiveCount = $falsePositiveCount;
  }
  
  public function getFalsePositiveCount()
  {
    return $this->falsePositiveCount;
  }
  
  public function setFalsePositiveRate($falsePositiveRate)
  {
    $this->falsePositiveRate = $falsePositiveRate;
  }
  
  public function getFalsePositiveRate()
  {
    return $this->falsePositiveRate;
  }
  
  public function setFalsePositiveRateAt1($falsePositiveRateAt1)
  {
    $this->falsePositiveRateAt1 = $falsePositiveRateAt1;
  }
  
  public function getFalsePositiveRateAt1()
  {
    return $this->falsePositiveRateAt1;
  }
  
  public function setMaxPredictions($maxPredictions)
  {
    $this->maxPredictions = $maxPredictions;
  }
  
  public function getMaxPredictions()
  {
    return $this->maxPredictions;
  }
  
  public function setPrecision($precision)
  {
    $this->precision = $precision;
  }
  
  public function getPrecision()
  {
    return $this->precision;
  }
  
  public function setPrecisionAt1($precisionAt1)
  {
    $this->precisionAt1 = $precisionAt1;
  }
  
  public function getPrecisionAt1()
  {
    return $this->precisionAt1;
  }
  
  public function setRecall($recall)
  {
    $this->recall = $recall;
  }
  
  public function getRecall()
  {
    return $this->recall;
  }
  
  public function setRecallAt1($recallAt1)
  {
    $this->recallAt1 = $recallAt1;
  }
  
  public function getRecallAt1()
  {
    return $this->recallAt1;
  }
  
  public function setTrueNegativeCount($trueNegativeCount)
  {
    $this->trueNegativeCount = $trueNegativeCount;
  }
  
  public function getTrueNegativeCount()
  {
    return $this->trueNegativeCount;
  }
  
  public function setTruePositiveCount($truePositiveCount)
  {
    $this->truePositiveCount = $truePositiveCount;
  }
  
  public function getTruePositiveCount()
  {
    return $this->truePositiveCount;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsClassificationEvaluationMetricsConfidenceMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsClassificationEvaluationMetricsConfidenceMetrics');
