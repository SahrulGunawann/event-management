<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ReferenceConfig extends \Google\Model
{
  
  public $name;
  
  public $resourceName;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleCloudApigeeV1ReferenceConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ReferenceConfig');
