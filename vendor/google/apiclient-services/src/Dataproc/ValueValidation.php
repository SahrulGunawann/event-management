<?php


namespace Google\Service\Dataproc;

class ValueValidation extends \Google\Collection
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


class_alias(ValueValidation::class, 'Google_Service_Dataproc_ValueValidation');
