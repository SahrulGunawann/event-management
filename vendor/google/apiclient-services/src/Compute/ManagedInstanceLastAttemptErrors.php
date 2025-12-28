<?php


namespace Google\Service\Compute;

class ManagedInstanceLastAttemptErrors extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = ManagedInstanceLastAttemptErrorsErrors::class;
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


class_alias(ManagedInstanceLastAttemptErrors::class, 'Google_Service_Compute_ManagedInstanceLastAttemptErrors');
