<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResizeRequestStatus extends \Google\Model
{
  protected $errorType = InstanceGroupManagerResizeRequestStatusError::class;
  protected $errorDataType = '';
  protected $lastAttemptType = InstanceGroupManagerResizeRequestStatusLastAttempt::class;
  protected $lastAttemptDataType = '';

  
  public function setError(InstanceGroupManagerResizeRequestStatusError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setLastAttempt(InstanceGroupManagerResizeRequestStatusLastAttempt $lastAttempt)
  {
    $this->lastAttempt = $lastAttempt;
  }
  
  public function getLastAttempt()
  {
    return $this->lastAttempt;
  }
}


class_alias(InstanceGroupManagerResizeRequestStatus::class, 'Google_Service_Compute_InstanceGroupManagerResizeRequestStatus');
