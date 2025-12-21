<?php


namespace Google\Service\Compute;

class ManagedInstanceLastAttempt extends \Google\Model
{
  protected $errorsType = ManagedInstanceLastAttemptErrors::class;
  protected $errorsDataType = '';

  
  public function setErrors(ManagedInstanceLastAttemptErrors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(ManagedInstanceLastAttempt::class, 'Google_Service_Compute_ManagedInstanceLastAttempt');
