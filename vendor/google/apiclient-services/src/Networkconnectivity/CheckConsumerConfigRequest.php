<?php


namespace Google\Service\Networkconnectivity;

class CheckConsumerConfigRequest extends \Google\Model
{
  
  public const REQUESTED_IP_VERSION_IP_VERSION_UNSPECIFIED = 'IP_VERSION_UNSPECIFIED';
  
  public const REQUESTED_IP_VERSION_IPV4 = 'IPV4';
  
  public const REQUESTED_IP_VERSION_IPV6 = 'IPV6';
  
  public $consumerNetwork;
  
  public $endpointProject;
  
  public $requestedIpVersion;
  
  public $serviceClass;

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setEndpointProject($endpointProject)
  {
    $this->endpointProject = $endpointProject;
  }
  
  public function getEndpointProject()
  {
    return $this->endpointProject;
  }
  
  public function setRequestedIpVersion($requestedIpVersion)
  {
    $this->requestedIpVersion = $requestedIpVersion;
  }
  
  public function getRequestedIpVersion()
  {
    return $this->requestedIpVersion;
  }
  
  public function setServiceClass($serviceClass)
  {
    $this->serviceClass = $serviceClass;
  }
  
  public function getServiceClass()
  {
    return $this->serviceClass;
  }
}


class_alias(CheckConsumerConfigRequest::class, 'Google_Service_Networkconnectivity_CheckConsumerConfigRequest');
