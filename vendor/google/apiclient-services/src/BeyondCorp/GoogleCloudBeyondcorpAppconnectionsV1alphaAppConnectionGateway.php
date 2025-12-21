<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnectionGateway extends \Google\Model
{
  
  public $appGateway;
  
  public $ingressPort;
  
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


class_alias(GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnectionGateway::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnectionGateway');
