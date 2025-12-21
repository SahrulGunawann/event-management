<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResizeRequestStatusLastAttemptError extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = InstanceGroupManagerResizeRequestStatusLastAttemptErrorErrors::class;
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


class_alias(InstanceGroupManagerResizeRequestStatusLastAttemptError::class, 'Google_Service_Compute_InstanceGroupManagerResizeRequestStatusLastAttemptError');
