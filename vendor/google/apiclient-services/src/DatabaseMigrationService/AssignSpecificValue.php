<?php


namespace Google\Service\DatabaseMigrationService;

class AssignSpecificValue extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AssignSpecificValue::class, 'Google_Service_DatabaseMigrationService_AssignSpecificValue');
