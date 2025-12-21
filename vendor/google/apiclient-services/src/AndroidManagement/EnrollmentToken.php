<?php


namespace Google\Service\AndroidManagement;

class EnrollmentToken extends \Google\Model
{
  
  public const ALLOW_PERSONAL_USAGE_ALLOW_PERSONAL_USAGE_UNSPECIFIED = 'ALLOW_PERSONAL_USAGE_UNSPECIFIED';
  
  public const ALLOW_PERSONAL_USAGE_PERSONAL_USAGE_ALLOWED = 'PERSONAL_USAGE_ALLOWED';
  
  public const ALLOW_PERSONAL_USAGE_PERSONAL_USAGE_DISALLOWED = 'PERSONAL_USAGE_DISALLOWED';
  
  public const ALLOW_PERSONAL_USAGE_PERSONAL_USAGE_DISALLOWED_USERLESS = 'PERSONAL_USAGE_DISALLOWED_USERLESS';
  
  public $additionalData;
  
  public $allowPersonalUsage;
  
  public $duration;
  
  public $expirationTimestamp;
  
  public $name;
  
  public $oneTimeOnly;
  
  public $policyName;
  
  public $qrCode;
  protected $userType = User::class;
  protected $userDataType = '';
  
  public $value;

  
  public function setAdditionalData($additionalData)
  {
    $this->additionalData = $additionalData;
  }
  
  public function getAdditionalData()
  {
    return $this->additionalData;
  }
  
  public function setAllowPersonalUsage($allowPersonalUsage)
  {
    $this->allowPersonalUsage = $allowPersonalUsage;
  }
  
  public function getAllowPersonalUsage()
  {
    return $this->allowPersonalUsage;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setExpirationTimestamp($expirationTimestamp)
  {
    $this->expirationTimestamp = $expirationTimestamp;
  }
  
  public function getExpirationTimestamp()
  {
    return $this->expirationTimestamp;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOneTimeOnly($oneTimeOnly)
  {
    $this->oneTimeOnly = $oneTimeOnly;
  }
  
  public function getOneTimeOnly()
  {
    return $this->oneTimeOnly;
  }
  
  public function setPolicyName($policyName)
  {
    $this->policyName = $policyName;
  }
  
  public function getPolicyName()
  {
    return $this->policyName;
  }
  
  public function setQrCode($qrCode)
  {
    $this->qrCode = $qrCode;
  }
  
  public function getQrCode()
  {
    return $this->qrCode;
  }
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(EnrollmentToken::class, 'Google_Service_AndroidManagement_EnrollmentToken');
