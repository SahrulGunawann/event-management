<?php


namespace Google\Service\SecurityCommandCenter;

class CustomModuleValidationErrors extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = CustomModuleValidationError::class;
  protected $errorsDataType = 'array';

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(CustomModuleValidationErrors::class, 'Google_Service_SecurityCommandCenter_CustomModuleValidationErrors');
