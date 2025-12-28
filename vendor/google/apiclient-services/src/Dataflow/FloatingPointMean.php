<?php


namespace Google\Service\Dataflow;

class FloatingPointMean extends \Google\Model
{
  protected $countType = SplitInt64::class;
  protected $countDataType = '';
  
  public $sum;

  
  public function setCount(SplitInt64 $count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  public function setSum($sum)
  {
    $this->sum = $sum;
  }
  public function getSum()
  {
    return $this->sum;
  }
}


class_alias(FloatingPointMean::class, 'Google_Service_Dataflow_FloatingPointMean');
