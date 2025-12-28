<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSConfidenceMetricsEntry extends \Google\Model
{
  
  public $confidenceThreshold;
  
  public $f1Score;
  
  public $f1ScoreAt1;
  
  public $falseNegativeCount;
  
  public $falsePositiveCount;
  
  public $falsePositiveRate;
  
  public $falsePositiveRateAt1;
  
  public $positionThreshold;
  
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
  
  public function setPositionThreshold($positionThreshold)
  {
    $this->positionThreshold = $positionThreshold;
  }
  
  public function getPositionThreshold()
  {
    return $this->positionThreshold;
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


class_alias(XPSConfidenceMetricsEntry::class, 'Google_Service_CloudNaturalLanguage_XPSConfidenceMetricsEntry');
