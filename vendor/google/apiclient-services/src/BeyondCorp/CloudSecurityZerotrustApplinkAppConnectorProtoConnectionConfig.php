<?php


namespace Google\Service\BeyondCorp;

class CloudSecurityZerotrustApplinkAppConnectorProtoConnectionConfig extends \Google\Collection
{
  protected $collection_key = 'gateway';
  
  public $applicationEndpoint;
  
  public $applicationName;
  protected $gatewayType = CloudSecurityZerotrustApplinkAppConnectorProtoGateway::class;
  protected $gatewayDataType = 'array';
  
  public $name;
  
  public $project;
  
  public $tunnelsPerGateway;
  
  public $userPort;

  
  public function setApplicationEndpoint($applicationEndpoint)
  {
    $this->applicationEndpoint = $applicationEndpoint;
  }
  
  public function getApplicationEndpoint()
  {
    return $this->applicationEndpoint;
  }
  
  public function setApplicationName($applicationName)
  {
    $this->applicationName = $applicationName;
  }
  
  public function getApplicationName()
  {
    return $this->applicationName;
  }
  
  public function setGateway($gateway)
  {
    $this->gateway = $gateway;
  }
  
  public function getGateway()
  {
    return $this->gateway;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setTunnelsPerGateway($tunnelsPerGateway)
  {
    $this->tunnelsPerGateway = $tunnelsPerGateway;
  }
  
  public function getTunnelsPerGateway()
  {
    return $this->tunnelsPerGateway;
  }
  
  public function setUserPort($userPort)
  {
    $this->userPort = $userPort;
  }
  
  public function getUserPort()
  {
    return $this->userPort;
  }
}


class_alias(CloudSecurityZerotrustApplinkAppConnectorProtoConnectionConfig::class, 'Google_Service_BeyondCorp_CloudSecurityZerotrustApplinkAppConnectorProtoConnectionConfig');
