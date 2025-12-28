<?php


namespace Google\Service\CCAIPlatform;

class DateList extends \Google\Collection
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


class_alias(DateList::class, 'Google_Service_CCAIPlatform_DateList');
