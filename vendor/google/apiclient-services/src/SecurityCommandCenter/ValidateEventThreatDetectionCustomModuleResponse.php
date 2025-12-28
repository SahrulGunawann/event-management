<?php


namespace Google\Service\SecurityCommandCenter;

class ValidateEventThreatDetectionCustomModuleResponse extends \Google\Model
{
  protected $errorsType = CustomModuleValidationErrors::class;
  protected $errorsDataType = '';

  
  public function setErrors(CustomModuleValidationErrors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(ValidateEventThreatDetectionCustomModuleResponse::class, 'Google_Service_SecurityCommandCenter_ValidateEventThreatDetectionCustomModuleResponse');
