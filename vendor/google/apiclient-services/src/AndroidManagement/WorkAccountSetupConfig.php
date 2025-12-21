<?php


namespace Google\Service\AndroidManagement;

class WorkAccountSetupConfig extends \Google\Model
{
  
  public const AUTHENTICATION_TYPE_AUTHENTICATION_TYPE_UNSPECIFIED = 'AUTHENTICATION_TYPE_UNSPECIFIED';
  
  public const AUTHENTICATION_TYPE_AUTHENTICATION_TYPE_NOT_ENFORCED = 'AUTHENTICATION_TYPE_NOT_ENFORCED';
  
  public const AUTHENTICATION_TYPE_GOOGLE_AUTHENTICATED = 'GOOGLE_AUTHENTICATED';
  
  public $authenticationType;
  
  public $requiredAccountEmail;

  
  public function setAuthenticationType($authenticationType)
  {
    $this->authenticationType = $authenticationType;
  }
  
  public function getAuthenticationType()
  {
    return $this->authenticationType;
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


class_alias(WorkAccountSetupConfig::class, 'Google_Service_AndroidManagement_WorkAccountSetupConfig');
