<?php


namespace Google\Service\AndroidManagement;

class CertValidationFailureEvent extends \Google\Model
{
  
  public $failureReason;

  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
}


class_alias(CertValidationFailureEvent::class, 'Google_Service_AndroidManagement_CertValidationFailureEvent');
