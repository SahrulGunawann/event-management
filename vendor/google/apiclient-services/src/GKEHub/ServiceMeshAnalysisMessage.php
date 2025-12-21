<?php


namespace Google\Service\GKEHub;

class ServiceMeshAnalysisMessage extends \Google\Collection
{
  protected $collection_key = 'resourcePaths';
  
  public $args;
  
  public $description;
  protected $messageBaseType = ServiceMeshAnalysisMessageBase::class;
  protected $messageBaseDataType = '';
  
  public $resourcePaths;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setMessageBase(ServiceMeshAnalysisMessageBase $messageBase)
  {
    $this->messageBase = $messageBase;
  }
  
  public function getMessageBase()
  {
    return $this->messageBase;
  }
  
  public function setResourcePaths($resourcePaths)
  {
    $this->resourcePaths = $resourcePaths;
  }
  
  public function getResourcePaths()
  {
    return $this->resourcePaths;
  }
}


class_alias(ServiceMeshAnalysisMessage::class, 'Google_Service_GKEHub_ServiceMeshAnalysisMessage');
