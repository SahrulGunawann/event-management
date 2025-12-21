<?php


namespace Google\Service\Dataflow;

class ApproximateReportedProgress extends \Google\Model
{
  protected $consumedParallelismType = ReportedParallelism::class;
  protected $consumedParallelismDataType = '';
  
  public $fractionConsumed;
  protected $positionType = Position::class;
  protected $positionDataType = '';
  protected $remainingParallelismType = ReportedParallelism::class;
  protected $remainingParallelismDataType = '';

  
  public function setConsumedParallelism(ReportedParallelism $consumedParallelism)
  {
    $this->consumedParallelism = $consumedParallelism;
  }
  
  public function getConsumedParallelism()
  {
    return $this->consumedParallelism;
  }
  public function setFractionConsumed($fractionConsumed)
  {
    $this->fractionConsumed = $fractionConsumed;
  }
  public function getFractionConsumed()
  {
    return $this->fractionConsumed;
  }
  
  public function setPosition(Position $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setRemainingParallelism(ReportedParallelism $remainingParallelism)
  {
    $this->remainingParallelism = $remainingParallelism;
  }
  
  public function getRemainingParallelism()
  {
    return $this->remainingParallelism;
  }
}


class_alias(ApproximateReportedProgress::class, 'Google_Service_Dataflow_ApproximateReportedProgress');
