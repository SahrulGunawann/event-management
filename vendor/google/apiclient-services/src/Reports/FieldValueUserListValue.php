<?php


namespace Google\Service\Reports;

class FieldValueUserListValue extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = FieldValueUserValue::class;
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


class_alias(FieldValueUserListValue::class, 'Google_Service_Reports_FieldValueUserListValue');
