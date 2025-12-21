<?php


namespace Google\Service\NetworkSecurity;

class GoogleCloudNetworksecurityV1GrpcEndpoint extends \Google\Model
{
  
  public $targetUri;

  
  public function setTargetUri($targetUri)
  {
    $this->targetUri = $targetUri;
  }
  
  public function getTargetUri()
  {
    return $this->targetUri;
  }
}


class_alias(GoogleCloudNetworksecurityV1GrpcEndpoint::class, 'Google_Service_NetworkSecurity_GoogleCloudNetworksecurityV1GrpcEndpoint');
