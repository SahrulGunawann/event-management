<?php


namespace Google\Service\AlertCenter;

class VoicemailRecipientError extends \Google\Model
{
  
  public const INVALID_REASON_EMAIL_INVALID_REASON_UNSPECIFIED = 'EMAIL_INVALID_REASON_UNSPECIFIED';
  
  public const INVALID_REASON_OUT_OF_QUOTA = 'OUT_OF_QUOTA';
  
  public const INVALID_REASON_RECIPIENT_DELETED = 'RECIPIENT_DELETED';
  
  public $email;
  
  public $invalidReason;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setInvalidReason($invalidReason)
  {
    $this->invalidReason = $invalidReason;
  }
  
  public function getInvalidReason()
  {
    return $this->invalidReason;
  }
}


class_alias(VoicemailRecipientError::class, 'Google_Service_AlertCenter_VoicemailRecipientError');
