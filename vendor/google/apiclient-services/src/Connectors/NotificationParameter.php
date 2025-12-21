<?php


namespace Google\Service\Connectors;

class NotificationParameter extends \Google\Collection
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


class_alias(NotificationParameter::class, 'Google_Service_Connectors_NotificationParameter');
