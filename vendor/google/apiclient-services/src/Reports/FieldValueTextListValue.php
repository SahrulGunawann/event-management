<?php


namespace Google\Service\Reports;

class FieldValueTextListValue extends \Google\Collection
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


class_alias(FieldValueTextListValue::class, 'Google_Service_Reports_FieldValueTextListValue');
