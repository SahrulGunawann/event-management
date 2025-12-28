<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesConfidenceMetricsEntry extends \Google\Model
{
  
  public $confidenceThreshold;
  
  public $f1Score;
  
  public $falseNegativeCount;
  
  public $falsePositiveCount;
  
  public $falsePositiveRate;
  
  public $precision;
  
  public $recall;
  
  public $trueNegativeCount;
  
  public $truePositiveCount;
  
  public $truePositiveRate;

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
  public function setTruePositiveRate($truePositiveRate)
  {
    $this->truePositiveRate = $truePositiveRate;
  }
  public function getTruePositiveRate()
  {
    return $this->truePositiveRate;
  }
}


class_alias(XPSTablesConfidenceMetricsEntry::class, 'Google_Service_CloudNaturalLanguage_XPSTablesConfidenceMetricsEntry');
