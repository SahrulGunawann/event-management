<?php


namespace Google\Service\GKEHub;

class GenerateConnectManifestResponse extends \Google\Collection
{
  protected $collection_key = 'manifest';
  protected $manifestType = ConnectAgentResource::class;
  protected $manifestDataType = 'array';

  
  public function setManifest($manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
}


class_alias(GenerateConnectManifestResponse::class, 'Google_Service_GKEHub_GenerateConnectManifestResponse');
