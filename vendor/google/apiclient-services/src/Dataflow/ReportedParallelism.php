<?php


namespace Google\Service\Dataflow;

class ReportedParallelism extends \Google\Model
{
  
  public $isInfinite;
  
  public $value;

  
  public function setIsInfinite($isInfinite)
  {
    $this->isInfinite = $isInfinite;
  }
  
  public function getIsInfinite()
  {
    return $this->isInfinite;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ReportedParallelism::class, 'Google_Service_Dataflow_ReportedParallelism');
