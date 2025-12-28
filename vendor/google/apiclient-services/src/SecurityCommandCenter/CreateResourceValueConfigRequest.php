<?php


namespace Google\Service\SecurityCommandCenter;

class CreateResourceValueConfigRequest extends \Google\Model
{
  
  public $parent;
  protected $resourceValueConfigType = GoogleCloudSecuritycenterV1ResourceValueConfig::class;
  protected $resourceValueConfigDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setResourceValueConfig(GoogleCloudSecuritycenterV1ResourceValueConfig $resourceValueConfig)
  {
    $this->resourceValueConfig = $resourceValueConfig;
  }
  
  public function getResourceValueConfig()
  {
    return $this->resourceValueConfig;
  }
}


class_alias(CreateResourceValueConfigRequest::class, 'Google_Service_SecurityCommandCenter_CreateResourceValueConfigRequest');
