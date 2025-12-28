<?php


namespace Google\Service\SQLAdmin;

class PasswordValidationPolicy extends \Google\Model
{
  
  public const COMPLEXITY_COMPLEXITY_UNSPECIFIED = 'COMPLEXITY_UNSPECIFIED';
  
  public const COMPLEXITY_COMPLEXITY_DEFAULT = 'COMPLEXITY_DEFAULT';
  
  public $complexity;
  
  public $disallowCompromisedCredentials;
  
  public $disallowUsernameSubstring;
  
  public $enablePasswordPolicy;
  
  public $minLength;
  
  public $passwordChangeInterval;
  
  public $reuseInterval;

  
  public function setComplexity($complexity)
  {
    $this->complexity = $complexity;
  }
  
  public function getComplexity()
  {
    return $this->complexity;
  }
  
  public function setDisallowCompromisedCredentials($disallowCompromisedCredentials)
  {
    $this->disallowCompromisedCredentials = $disallowCompromisedCredentials;
  }
  
  public function getDisallowCompromisedCredentials()
  {
    return $this->disallowCompromisedCredentials;
  }
  
  public function setDisallowUsernameSubstring($disallowUsernameSubstring)
  {
    $this->disallowUsernameSubstring = $disallowUsernameSubstring;
  }
  
  public function getDisallowUsernameSubstring()
  {
    return $this->disallowUsernameSubstring;
  }
  
  public function setEnablePasswordPolicy($enablePasswordPolicy)
  {
    $this->enablePasswordPolicy = $enablePasswordPolicy;
  }
  
  public function getEnablePasswordPolicy()
  {
    return $this->enablePasswordPolicy;
  }
  
  public function setMinLength($minLength)
  {
    $this->minLength = $minLength;
  }
  
  public function getMinLength()
  {
    return $this->minLength;
  }
  
  public function setPasswordChangeInterval($passwordChangeInterval)
  {
    $this->passwordChangeInterval = $passwordChangeInterval;
  }
  
  public function getPasswordChangeInterval()
  {
    return $this->passwordChangeInterval;
  }
  
  public function setReuseInterval($reuseInterval)
  {
    $this->reuseInterval = $reuseInterval;
  }
  
  public function getReuseInterval()
  {
    return $this->reuseInterval;
  }
}


class_alias(PasswordValidationPolicy::class, 'Google_Service_SQLAdmin_PasswordValidationPolicy');
