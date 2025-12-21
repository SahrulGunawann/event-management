<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityProfileEnvironmentAssociation extends \Google\Model
{
  
  public $attachTime;
  
  public $name;
  
  public $securityProfileRevisionId;

  
  public function setAttachTime($attachTime)
  {
    $this->attachTime = $attachTime;
  }
  
  public function getAttachTime()
  {
    return $this->attachTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecurityProfileRevisionId($securityProfileRevisionId)
  {
    $this->securityProfileRevisionId = $securityProfileRevisionId;
  }
  
  public function getSecurityProfileRevisionId()
  {
    return $this->securityProfileRevisionId;
  }
}


class_alias(GoogleCloudApigeeV1SecurityProfileEnvironmentAssociation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityProfileEnvironmentAssociation');
