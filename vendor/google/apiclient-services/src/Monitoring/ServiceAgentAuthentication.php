<?php


namespace Google\Service\Monitoring;

class ServiceAgentAuthentication extends \Google\Model
{
  
  public const TYPE_SERVICE_AGENT_AUTHENTICATION_TYPE_UNSPECIFIED = 'SERVICE_AGENT_AUTHENTICATION_TYPE_UNSPECIFIED';
  
  public const TYPE_OIDC_TOKEN = 'OIDC_TOKEN';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ServiceAgentAuthentication::class, 'Google_Service_Monitoring_ServiceAgentAuthentication');
