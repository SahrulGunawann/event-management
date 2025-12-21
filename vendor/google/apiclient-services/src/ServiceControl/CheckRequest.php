<?php


namespace Google\Service\ServiceControl;

class CheckRequest extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $attributesType = AttributeContext::class;
  protected $attributesDataType = '';
  
  public $flags;
  protected $resourcesType = ResourceInfo::class;
  protected $resourcesDataType = 'array';
  
  public $serviceConfigId;

  
  public function setAttributes(AttributeContext $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setFlags($flags)
  {
    $this->flags = $flags;
  }
  
  public function getFlags()
  {
    return $this->flags;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setServiceConfigId($serviceConfigId)
  {
    $this->serviceConfigId = $serviceConfigId;
  }
  
  public function getServiceConfigId()
  {
    return $this->serviceConfigId;
  }
}


class_alias(CheckRequest::class, 'Google_Service_ServiceControl_CheckRequest');
