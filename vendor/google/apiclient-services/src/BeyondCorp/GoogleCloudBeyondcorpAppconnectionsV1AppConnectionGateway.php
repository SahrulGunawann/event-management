<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectionsV1AppConnectionGateway extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_GCP_REGIONAL_MIG = 'GCP_REGIONAL_MIG';
  
  public $appGateway;
  
  public $ingressPort;
  
  public $l7psc;
  
  public $type;
  
  public $uri;

  
  public function setAppGateway($appGateway)
  {
    $this->appGateway = $appGateway;
  }
  
  public function getAppGateway()
  {
    return $this->appGateway;
  }
  
  public function setIngressPort($ingressPort)
  {
    $this->ingressPort = $ingressPort;
  }
  
  public function getIngressPort()
  {
    return $this->ingressPort;
  }
  
  public function setL7psc($l7psc)
  {
    $this->l7psc = $l7psc;
  }
  
  public function getL7psc()
  {
    return $this->l7psc;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectionsV1AppConnectionGateway::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectionsV1AppConnectionGateway');
