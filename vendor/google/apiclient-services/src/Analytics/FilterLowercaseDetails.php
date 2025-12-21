<?php


namespace Google\Service\Analytics;

class FilterLowercaseDetails extends \Google\Model
{
  
  public $field;
  
  public $fieldIndex;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setFieldIndex($fieldIndex)
  {
    $this->fieldIndex = $fieldIndex;
  }
  
  public function getFieldIndex()
  {
    return $this->fieldIndex;
  }
}


class_alias(FilterLowercaseDetails::class, 'Google_Service_Analytics_FilterLowercaseDetails');
