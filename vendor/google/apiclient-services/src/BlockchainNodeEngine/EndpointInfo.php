<?php


namespace Google\Service\BlockchainNodeEngine;

class EndpointInfo extends \Google\Model
{
  
  public $jsonRpcApiEndpoint;
  
  public $websocketsApiEndpoint;

  
  public function setJsonRpcApiEndpoint($jsonRpcApiEndpoint)
  {
    $this->jsonRpcApiEndpoint = $jsonRpcApiEndpoint;
  }
  
  public function getJsonRpcApiEndpoint()
  {
    return $this->jsonRpcApiEndpoint;
  }
  
  public function setWebsocketsApiEndpoint($websocketsApiEndpoint)
  {
    $this->websocketsApiEndpoint = $websocketsApiEndpoint;
  }
  
  public function getWebsocketsApiEndpoint()
  {
    return $this->websocketsApiEndpoint;
  }
}


class_alias(EndpointInfo::class, 'Google_Service_BlockchainNodeEngine_EndpointInfo');
