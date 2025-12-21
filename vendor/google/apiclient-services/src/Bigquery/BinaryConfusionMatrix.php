<?php


namespace Google\Service\Bigquery;

class BinaryConfusionMatrix extends \Google\Model
{
  
  public $accuracy;
  
  public $f1Score;
  
  public $falseNegatives;
  
  public $falsePositives;
  
  public $positiveClassThreshold;
  
  public $precision;
  
  public $recall;
  
  public $trueNegatives;
  
  public $truePositives;

  public function setAccuracy($accuracy)
  {
    $this->accuracy = $accuracy;
  }
  public function getAccuracy()
  {
    return $this->accuracy;
  }
  public function setF1Score($f1Score)
  {
    $this->f1Score = $f1Score;
  }
  public function getF1Score()
  {
    return $this->f1Score;
  }
  
  public function setFalseNegatives($falseNegatives)
  {
    $this->falseNegatives = $falseNegatives;
  }
  
  public function getFalseNegatives()
  {
    return $this->falseNegatives;
  }
  
  public function setFalsePositives($falsePositives)
  {
    $this->falsePositives = $falsePositives;
  }
  
  public function getFalsePositives()
  {
    return $this->falsePositives;
  }
  public function setPositiveClassThreshold($positiveClassThreshold)
  {
    $this->positiveClassThreshold = $positiveClassThreshold;
  }
  public function getPositiveClassThreshold()
  {
    return $this->positiveClassThreshold;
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
  
  public function setTrueNegatives($trueNegatives)
  {
    $this->trueNegatives = $trueNegatives;
  }
  
  public function getTrueNegatives()
  {
    return $this->trueNegatives;
  }
  
  public function setTruePositives($truePositives)
  {
    $this->truePositives = $truePositives;
  }
  
  public function getTruePositives()
  {
    return $this->truePositives;
  }
}


class_alias(BinaryConfusionMatrix::class, 'Google_Service_Bigquery_BinaryConfusionMatrix');
