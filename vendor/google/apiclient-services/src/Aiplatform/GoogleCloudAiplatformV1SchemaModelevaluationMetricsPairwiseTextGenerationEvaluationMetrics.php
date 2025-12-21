<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsPairwiseTextGenerationEvaluationMetrics extends \Google\Model
{
  
  public $accuracy;
  
  public $baselineModelWinRate;
  
  public $cohensKappa;
  
  public $f1Score;
  
  public $falseNegativeCount;
  
  public $falsePositiveCount;
  
  public $humanPreferenceBaselineModelWinRate;
  
  public $humanPreferenceModelWinRate;
  
  public $modelWinRate;
  
  public $precision;
  
  public $recall;
  
  public $trueNegativeCount;
  
  public $truePositiveCount;

  
  public function setAccuracy($accuracy)
  {
    $this->accuracy = $accuracy;
  }
  
  public function getAccuracy()
  {
    return $this->accuracy;
  }
  
  public function setBaselineModelWinRate($baselineModelWinRate)
  {
    $this->baselineModelWinRate = $baselineModelWinRate;
  }
  
  public function getBaselineModelWinRate()
  {
    return $this->baselineModelWinRate;
  }
  
  public function setCohensKappa($cohensKappa)
  {
    $this->cohensKappa = $cohensKappa;
  }
  
  public function getCohensKappa()
  {
    return $this->cohensKappa;
  }
  
  public function setF1Score($f1Score)
  {
    $this->f1Score = $f1Score;
  }
  
  public function getF1Score()
  {
    return $this->f1Score;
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
  
  public function setHumanPreferenceBaselineModelWinRate($humanPreferenceBaselineModelWinRate)
  {
    $this->humanPreferenceBaselineModelWinRate = $humanPreferenceBaselineModelWinRate;
  }
  
  public function getHumanPreferenceBaselineModelWinRate()
  {
    return $this->humanPreferenceBaselineModelWinRate;
  }
  
  public function setHumanPreferenceModelWinRate($humanPreferenceModelWinRate)
  {
    $this->humanPreferenceModelWinRate = $humanPreferenceModelWinRate;
  }
  
  public function getHumanPreferenceModelWinRate()
  {
    return $this->humanPreferenceModelWinRate;
  }
  
  public function setModelWinRate($modelWinRate)
  {
    $this->modelWinRate = $modelWinRate;
  }
  
  public function getModelWinRate()
  {
    return $this->modelWinRate;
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


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsPairwiseTextGenerationEvaluationMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsPairwiseTextGenerationEvaluationMetrics');
