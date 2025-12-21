<?php


namespace Google\Service\Dataproc;

class Quantiles extends \Google\Model
{
  
  public $count;
  
  public $maximum;
  
  public $minimum;
  
  public $percentile25;
  
  public $percentile50;
  
  public $percentile75;
  
  public $sum;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setMaximum($maximum)
  {
    $this->maximum = $maximum;
  }
  
  public function getMaximum()
  {
    return $this->maximum;
  }
  
  public function setMinimum($minimum)
  {
    $this->minimum = $minimum;
  }
  
  public function getMinimum()
  {
    return $this->minimum;
  }
  
  public function setPercentile25($percentile25)
  {
    $this->percentile25 = $percentile25;
  }
  
  public function getPercentile25()
  {
    return $this->percentile25;
  }
  
  public function setPercentile50($percentile50)
  {
    $this->percentile50 = $percentile50;
  }
  
  public function getPercentile50()
  {
    return $this->percentile50;
  }
  
  public function setPercentile75($percentile75)
  {
    $this->percentile75 = $percentile75;
  }
  
  public function getPercentile75()
  {
    return $this->percentile75;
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


class_alias(Quantiles::class, 'Google_Service_Dataproc_Quantiles');
