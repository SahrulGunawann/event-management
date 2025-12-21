<?php


namespace Google\Service\Compute;

class OperationError extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = OperationErrorErrors::class;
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


class_alias(OperationError::class, 'Google_Service_Compute_OperationError');
