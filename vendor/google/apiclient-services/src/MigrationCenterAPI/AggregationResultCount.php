<?php


namespace Google\Service\MigrationCenterAPI;

class AggregationResultCount extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AggregationResultCount::class, 'Google_Service_MigrationCenterAPI_AggregationResultCount');
