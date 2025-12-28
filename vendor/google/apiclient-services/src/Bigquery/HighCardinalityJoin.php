<?php


namespace Google\Service\Bigquery;

class HighCardinalityJoin extends \Google\Model
{
  
  public $leftRows;
  
  public $outputRows;
  
  public $rightRows;
  
  public $stepIndex;

  
  public function setLeftRows($leftRows)
  {
    $this->leftRows = $leftRows;
  }
  
  public function getLeftRows()
  {
    return $this->leftRows;
  }
  
  public function setOutputRows($outputRows)
  {
    $this->outputRows = $outputRows;
  }
  
  public function getOutputRows()
  {
    return $this->outputRows;
  }
  
  public function setRightRows($rightRows)
  {
    $this->rightRows = $rightRows;
  }
  
  public function getRightRows()
  {
    return $this->rightRows;
  }
  
  public function setStepIndex($stepIndex)
  {
    $this->stepIndex = $stepIndex;
  }
  
  public function getStepIndex()
  {
    return $this->stepIndex;
  }
}


class_alias(HighCardinalityJoin::class, 'Google_Service_Bigquery_HighCardinalityJoin');
