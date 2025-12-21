<?php


namespace Google\Service\CloudSearch;

class DoubleValues extends \Google\Collection
{
  protected $collection_key = 'values';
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


class_alias(DoubleValues::class, 'Google_Service_CloudSearch_DoubleValues');
