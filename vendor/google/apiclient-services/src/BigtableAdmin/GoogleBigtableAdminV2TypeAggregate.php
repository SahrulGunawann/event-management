<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeAggregate extends \Google\Model
{
  protected $hllppUniqueCountType = GoogleBigtableAdminV2TypeAggregateHyperLogLogPlusPlusUniqueCount::class;
  protected $hllppUniqueCountDataType = '';
  protected $inputTypeType = Type::class;
  protected $inputTypeDataType = '';
  protected $maxType = GoogleBigtableAdminV2TypeAggregateMax::class;
  protected $maxDataType = '';
  protected $minType = GoogleBigtableAdminV2TypeAggregateMin::class;
  protected $minDataType = '';
  protected $stateTypeType = Type::class;
  protected $stateTypeDataType = '';
  protected $sumType = GoogleBigtableAdminV2TypeAggregateSum::class;
  protected $sumDataType = '';

  
  public function setHllppUniqueCount(GoogleBigtableAdminV2TypeAggregateHyperLogLogPlusPlusUniqueCount $hllppUniqueCount)
  {
    $this->hllppUniqueCount = $hllppUniqueCount;
  }
  
  public function getHllppUniqueCount()
  {
    return $this->hllppUniqueCount;
  }
  
  public function setInputType(Type $inputType)
  {
    $this->inputType = $inputType;
  }
  
  public function getInputType()
  {
    return $this->inputType;
  }
  
  public function setMax(GoogleBigtableAdminV2TypeAggregateMax $max)
  {
    $this->max = $max;
  }
  
  public function getMax()
  {
    return $this->max;
  }
  
  public function setMin(GoogleBigtableAdminV2TypeAggregateMin $min)
  {
    $this->min = $min;
  }
  
  public function getMin()
  {
    return $this->min;
  }
  
  public function setStateType(Type $stateType)
  {
    $this->stateType = $stateType;
  }
  
  public function getStateType()
  {
    return $this->stateType;
  }
  
  public function setSum(GoogleBigtableAdminV2TypeAggregateSum $sum)
  {
    $this->sum = $sum;
  }
  
  public function getSum()
  {
    return $this->sum;
  }
}


class_alias(GoogleBigtableAdminV2TypeAggregate::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeAggregate');
