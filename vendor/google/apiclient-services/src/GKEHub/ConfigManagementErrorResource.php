<?php


namespace Google\Service\GKEHub;

class ConfigManagementErrorResource extends \Google\Model
{
  protected $resourceGvkType = ConfigManagementGroupVersionKind::class;
  protected $resourceGvkDataType = '';
  
  public $resourceName;
  
  public $resourceNamespace;
  
  public $sourcePath;

  
  public function setResourceGvk(ConfigManagementGroupVersionKind $resourceGvk)
  {
    $this->resourceGvk = $resourceGvk;
  }
  
  public function getResourceGvk()
  {
    return $this->resourceGvk;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setResourceNamespace($resourceNamespace)
  {
    $this->resourceNamespace = $resourceNamespace;
  }
  
  public function getResourceNamespace()
  {
    return $this->resourceNamespace;
  }
  
  public function setSourcePath($sourcePath)
  {
    $this->sourcePath = $sourcePath;
  }
  
  public function getSourcePath()
  {
    return $this->sourcePath;
  }
}


class_alias(ConfigManagementErrorResource::class, 'Google_Service_GKEHub_ConfigManagementErrorResource');
