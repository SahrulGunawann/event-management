<?php


namespace Google\Service\Reports;

class FieldValueSelectionListValue extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = FieldValueSelectionValue::class;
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


class_alias(FieldValueSelectionListValue::class, 'Google_Service_Reports_FieldValueSelectionListValue');
