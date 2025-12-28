<?php


namespace Google\Service\Dataflow;

class DistributionUpdate extends \Google\Model
{
  protected $countType = SplitInt64::class;
  protected $countDataType = '';
  protected $histogramType = Histogram::class;
  protected $histogramDataType = '';
  protected $maxType = SplitInt64::class;
  protected $maxDataType = '';
  protected $minType = SplitInt64::class;
  protected $minDataType = '';
  protected $sumType = SplitInt64::class;
  protected $sumDataType = '';
  
  public $sumOfSquares;

  
  public function setCount(SplitInt64 $count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setHistogram(Histogram $histogram)
  {
    $this->histogram = $histogram;
  }
  
  public function getHistogram()
  {
    return $this->histogram;
  }
  
  public function setMax(SplitInt64 $max)
  {
    $this->max = $max;
  }
  
  public function getMax()
  {
    return $this->max;
  }
  
  public function setMin(SplitInt64 $min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
  
  public function setSum(SplitInt64 $sum)
  {
    $this->sum = $sum;
  }
  
  public function getSum()
  {
    return $this->sum;
  }
  public function setSumOfSquares($sumOfSquares)
  {
    $this->sumOfSquares = $sumOfSquares;
  }
  public function getSumOfSquares()
  {
    return $this->sumOfSquares;
  }
}


class_alias(DistributionUpdate::class, 'Google_Service_Dataflow_DistributionUpdate');
