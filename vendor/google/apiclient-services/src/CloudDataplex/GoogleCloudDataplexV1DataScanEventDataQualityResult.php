<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataScanEventDataQualityResult extends \Google\Model
{
  
  public $columnScore;
  
  public $dimensionPassed;
  
  public $dimensionScore;
  
  public $passed;
  
  public $rowCount;
  
  public $score;

  
  public function setColumnScore($columnScore)
  {
    $this->columnScore = $columnScore;
  }
  
  public function getColumnScore()
  {
    return $this->columnScore;
  }
  
  public function setDimensionPassed($dimensionPassed)
  {
    $this->dimensionPassed = $dimensionPassed;
  }
  
  public function getDimensionPassed()
  {
    return $this->dimensionPassed;
  }
  
  public function setDimensionScore($dimensionScore)
  {
    $this->dimensionScore = $dimensionScore;
  }
  
  public function getDimensionScore()
  {
    return $this->dimensionScore;
  }
  
  public function setPassed($passed)
  {
    $this->passed = $passed;
  }
  
  public function getPassed()
  {
    return $this->passed;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudDataplexV1DataScanEventDataQualityResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataScanEventDataQualityResult');
