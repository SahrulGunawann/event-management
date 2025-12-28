<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResizeRequestStatusLastAttempt extends \Google\Model
{
  protected $errorType = InstanceGroupManagerResizeRequestStatusLastAttemptError::class;
  protected $errorDataType = '';

  
  public function setError(InstanceGroupManagerResizeRequestStatusLastAttemptError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
}


class_alias(InstanceGroupManagerResizeRequestStatusLastAttempt::class, 'Google_Service_Compute_InstanceGroupManagerResizeRequestStatusLastAttempt');
