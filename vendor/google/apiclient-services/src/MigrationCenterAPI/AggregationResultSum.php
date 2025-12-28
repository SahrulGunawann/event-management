<?php


namespace Google\Service\MigrationCenterAPI;

class AggregationResultSum extends \Google\Model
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


class_alias(AggregationResultSum::class, 'Google_Service_MigrationCenterAPI_AggregationResultSum');
