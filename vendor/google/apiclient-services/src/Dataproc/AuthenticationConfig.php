<?php


namespace Google\Service\Dataproc;

class AuthenticationConfig extends \Google\Model
{
  
  public const USER_WORKLOAD_AUTHENTICATION_TYPE_AUTHENTICATION_TYPE_UNSPECIFIED = 'AUTHENTICATION_TYPE_UNSPECIFIED';
  
  public const USER_WORKLOAD_AUTHENTICATION_TYPE_SERVICE_ACCOUNT = 'SERVICE_ACCOUNT';
  
  public const USER_WORKLOAD_AUTHENTICATION_TYPE_END_USER_CREDENTIALS = 'END_USER_CREDENTIALS';
  
  public $userWorkloadAuthenticationType;

  
  public function setUserWorkloadAuthenticationType($userWorkloadAuthenticationType)
  {
    $this->userWorkloadAuthenticationType = $userWorkloadAuthenticationType;
  }
  
  public function getUserWorkloadAuthenticationType()
  {
    return $this->userWorkloadAuthenticationType;
  }
}


class_alias(AuthenticationConfig::class, 'Google_Service_Dataproc_AuthenticationConfig');
