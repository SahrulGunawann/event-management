<?php


namespace Google\Service\Logging;

class SummaryField extends \Google\Model
{
  
  public $field;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
}


class_alias(SummaryField::class, 'Google_Service_Logging_SummaryField');
