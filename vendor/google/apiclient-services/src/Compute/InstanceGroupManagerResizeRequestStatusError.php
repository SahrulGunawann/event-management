<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResizeRequestStatusError extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = InstanceGroupManagerResizeRequestStatusErrorErrors::class;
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


class_alias(InstanceGroupManagerResizeRequestStatusError::class, 'Google_Service_Compute_InstanceGroupManagerResizeRequestStatusError');
