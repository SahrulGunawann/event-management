<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EnvironmentGroupAttachment extends \Google\Model
{
  
  public $createdAt;
  
  public $environment;
  
  public $environmentGroupId;
  
  public $name;

  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setEnvironmentGroupId($environmentGroupId)
  {
    $this->environmentGroupId = $environmentGroupId;
  }
  
  public function getEnvironmentGroupId()
  {
    return $this->environmentGroupId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudApigeeV1EnvironmentGroupAttachment::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EnvironmentGroupAttachment');
