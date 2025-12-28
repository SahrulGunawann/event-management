<?php


namespace Google\Service\Compute;

class LogConfigCounterOptions extends \Google\Collection
{
  protected $collection_key = 'customFields';
  protected $customFieldsType = LogConfigCounterOptionsCustomField::class;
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


class_alias(LogConfigCounterOptions::class, 'Google_Service_Compute_LogConfigCounterOptions');
