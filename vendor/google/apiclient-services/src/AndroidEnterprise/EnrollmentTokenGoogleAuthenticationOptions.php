<?php


namespace Google\Service\AndroidEnterprise;

class EnrollmentTokenGoogleAuthenticationOptions extends \Google\Model
{
  
  public const AUTHENTICATION_REQUIREMENT_authenticationRequirementUnspecified = 'authenticationRequirementUnspecified';
  
  public const AUTHENTICATION_REQUIREMENT_optional = 'optional';
  
  public const AUTHENTICATION_REQUIREMENT_required = 'required';
  
  public $authenticationRequirement;
  
  public $requiredAccountEmail;

  
  public function setAuthenticationRequirement($authenticationRequirement)
  {
    $this->authenticationRequirement = $authenticationRequirement;
  }
  
  public function getAuthenticationRequirement()
  {
    return $this->authenticationRequirement;
  }
  
  public function setRequiredAccountEmail($requiredAccountEmail)
  {
    $this->requiredAccountEmail = $requiredAccountEmail;
  }
  
  public function getRequiredAccountEmail()
  {
    return $this->requiredAccountEmail;
  }
}


class_alias(EnrollmentTokenGoogleAuthenticationOptions::class, 'Google_Service_AndroidEnterprise_EnrollmentTokenGoogleAuthenticationOptions');
