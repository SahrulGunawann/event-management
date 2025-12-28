<?php


namespace Google\Service\SQLAdmin;

class OperationErrors extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = OperationError::class;
  protected $errorsDataType = 'array';
  
  public $kind;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(OperationErrors::class, 'Google_Service_SQLAdmin_OperationErrors');
