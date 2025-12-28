<?php


namespace Google\Service\Dataflow;

class IntegerMean extends \Google\Model
{
  protected $countType = SplitInt64::class;
  protected $countDataType = '';
  protected $sumType = SplitInt64::class;
  protected $sumDataType = '';

  
  public function setCount(SplitInt64 $count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setSum(SplitInt64 $sum)
  {
    $this->sum = $sum;
  }
  
  public function getSum()
  {
    return $this->sum;
  }
}


class_alias(IntegerMean::class, 'Google_Service_Dataflow_IntegerMean');
