<?php


namespace Google\Service\GKEHub;

class ConnectAgentResource extends \Google\Model
{
  
  public $manifest;
  protected $typeType = TypeMeta::class;
  protected $typeDataType = '';

  
  public function setManifest($manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
  
  public function setType(TypeMeta $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ConnectAgentResource::class, 'Google_Service_GKEHub_ConnectAgentResource');
