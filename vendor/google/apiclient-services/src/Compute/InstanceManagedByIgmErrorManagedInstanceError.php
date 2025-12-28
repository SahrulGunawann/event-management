<?php


namespace Google\Service\Compute;

class InstanceManagedByIgmErrorManagedInstanceError extends \Google\Model
{
  
  public $code;
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(InstanceManagedByIgmErrorManagedInstanceError::class, 'Google_Service_Compute_InstanceManagedByIgmErrorManagedInstanceError');
