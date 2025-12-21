<?php


namespace Google\Service\Dfareporting;

class OptimizationActivity extends \Google\Model
{
  
  public $floodlightActivityId;
  protected $floodlightActivityIdDimensionValueType = DimensionValue::class;
  protected $floodlightActivityIdDimensionValueDataType = '';
  
  public $weight;

  
  public function setFloodlightActivityId($floodlightActivityId)
  {
    $this->floodlightActivityId = $floodlightActivityId;
  }
  
  public function getFloodlightActivityId()
  {
    return $this->floodlightActivityId;
  }
  
  public function setFloodlightActivityIdDimensionValue(DimensionValue $floodlightActivityIdDimensionValue)
  {
    $this->floodlightActivityIdDimensionValue = $floodlightActivityIdDimensionValue;
  }
  
  public function getFloodlightActivityIdDimensionValue()
  {
    return $this->floodlightActivityIdDimensionValue;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(OptimizationActivity::class, 'Google_Service_Dfareporting_OptimizationActivity');
