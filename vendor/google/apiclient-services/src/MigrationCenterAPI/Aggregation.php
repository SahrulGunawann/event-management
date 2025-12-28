<?php


namespace Google\Service\MigrationCenterAPI;

class Aggregation extends \Google\Model
{
  protected $countType = AggregationCount::class;
  protected $countDataType = '';
  
  public $field;
  protected $frequencyType = AggregationFrequency::class;
  protected $frequencyDataType = '';
  protected $histogramType = AggregationHistogram::class;
  protected $histogramDataType = '';
  protected $sumType = AggregationSum::class;
  protected $sumDataType = '';

  
  public function setCount(AggregationCount $count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setFrequency(AggregationFrequency $frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  
  public function setHistogram(AggregationHistogram $histogram)
  {
    $this->histogram = $histogram;
  }
  
  public function getHistogram()
  {
    return $this->histogram;
  }
  
  public function setSum(AggregationSum $sum)
  {
    $this->sum = $sum;
  }
  
  public function getSum()
  {
    return $this->sum;
  }
}


class_alias(Aggregation::class, 'Google_Service_MigrationCenterAPI_Aggregation');
