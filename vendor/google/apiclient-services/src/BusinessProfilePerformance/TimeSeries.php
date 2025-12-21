<?php


namespace Google\Service\BusinessProfilePerformance;

class TimeSeries extends \Google\Collection
{
  protected $collection_key = 'datedValues';
  protected $datedValuesType = DatedValue::class;
  protected $datedValuesDataType = 'array';

  
  public function setDatedValues($datedValues)
  {
    $this->datedValues = $datedValues;
  }
  
  public function getDatedValues()
  {
    return $this->datedValues;
  }
}


class_alias(TimeSeries::class, 'Google_Service_BusinessProfilePerformance_TimeSeries');
