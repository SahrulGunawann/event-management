<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSImageSegmentationEvaluationMetricsConfidenceMetricsEntry extends \Google\Model
{
  
  public $confidenceThreshold;
  protected $confusionMatrixType = XPSConfusionMatrix::class;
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
  
  public function setConfusionMatrix(XPSConfusionMatrix $confusionMatrix)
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


class_alias(XPSImageSegmentationEvaluationMetricsConfidenceMetricsEntry::class, 'Google_Service_CloudNaturalLanguage_XPSImageSegmentationEvaluationMetricsConfidenceMetricsEntry');
