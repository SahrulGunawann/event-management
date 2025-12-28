<?php


namespace Google\Service\NetworkManagement;

class CloudFunctionEndpoint extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(CloudFunctionEndpoint::class, 'Google_Service_NetworkManagement_CloudFunctionEndpoint');
