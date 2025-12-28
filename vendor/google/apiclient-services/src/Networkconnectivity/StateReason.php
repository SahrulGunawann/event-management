<?php


namespace Google\Service\Networkconnectivity;

class StateReason extends \Google\Model
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const CODE_REJECTED = 'REJECTED';
  
  public const CODE_PAUSED = 'PAUSED';
  
  public const CODE_FAILED = 'FAILED';
  
  public const CODE_UPDATE_PENDING_REVIEW = 'UPDATE_PENDING_REVIEW';
  
  public const CODE_UPDATE_REJECTED = 'UPDATE_REJECTED';
  
  public const CODE_UPDATE_FAILED = 'UPDATE_FAILED';
  
  public $code;
  
  public $message;
  
  public $userDetails;

  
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
  
  public function setUserDetails($userDetails)
  {
    $this->userDetails = $userDetails;
  }
  
  public function getUserDetails()
  {
    return $this->userDetails;
  }
}


class_alias(StateReason::class, 'Google_Service_Networkconnectivity_StateReason');
