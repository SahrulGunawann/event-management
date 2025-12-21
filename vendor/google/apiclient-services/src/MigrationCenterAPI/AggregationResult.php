<?php


namespace Google\Service\MigrationCenterAPI;

class AggregationResult extends \Google\Model
{
  protected $countType = AggregationResultCount::class;
  protected $countDataType = '';
  
  public $field;
  protected $frequencyType = AggregationResultFrequency::class;
  protected $frequencyDataType = '';
  protected $histogramType = AggregationResultHistogram::class;
  protected $histogramDataType = '';
  protected $sumType = AggregationResultSum::class;
  protected $sumDataType = '';

  
  public function setCount(AggregationResultCount $count)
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
  
  public function setFrequency(AggregationResultFrequency $frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  
  public function setHistogram(AggregationResultHistogram $histogram)
  {
    $this->histogram = $histogram;
  }
  
  public function getHistogram()
  {
    return $this->histogram;
  }
  
  public function setSum(AggregationResultSum $sum)
  {
    $this->sum = $sum;
  }
  
  public function getSum()
  {
    return $this->sum;
  }
}


class_alias(AggregationResult::class, 'Google_Service_MigrationCenterAPI_AggregationResult');
