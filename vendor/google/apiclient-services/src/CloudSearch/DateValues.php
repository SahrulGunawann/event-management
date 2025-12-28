<?php


namespace Google\Service\CloudSearch;

class DateValues extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = Date::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(DateValues::class, 'Google_Service_CloudSearch_DateValues');
