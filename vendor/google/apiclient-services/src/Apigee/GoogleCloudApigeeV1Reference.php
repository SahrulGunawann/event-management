<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Reference extends \Google\Model
{
  
  public $description;
  
  public $name;
  
  public $refers;
  
  public $resourceType;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRefers($refers)
  {
    $this->refers = $refers;
  }
  
  public function getRefers()
  {
    return $this->refers;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(GoogleCloudApigeeV1Reference::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Reference');
