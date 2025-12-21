<?php


namespace Google\Service\MigrationCenterAPI;

class AggregationResultFrequency extends \Google\Model
{
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(AggregationResultFrequency::class, 'Google_Service_MigrationCenterAPI_AggregationResultFrequency');
