<?php


namespace Google\Service\GameServices;

class CounterOptions extends \Google\Collection
{
  protected $collection_key = 'customFields';
  protected $customFieldsType = CustomField::class;
  protected $customFieldsDataType = 'array';
  
  public $field;
  
  public $metric;

  
  public function setCustomFields($customFields)
  {
    $this->customFields = $customFields;
  }
  
  public function getCustomFields()
  {
    return $this->customFields;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
}


class_alias(CounterOptions::class, 'Google_Service_GameServices_CounterOptions');
