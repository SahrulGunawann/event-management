<?php


namespace Google\Service\CloudIdentity;

class SamlSpConfig extends \Google\Model
{
  
  public $assertionConsumerServiceUri;
  
  public $entityId;

  
  public function setAssertionConsumerServiceUri($assertionConsumerServiceUri)
  {
    $this->assertionConsumerServiceUri = $assertionConsumerServiceUri;
  }
  
  public function getAssertionConsumerServiceUri()
  {
    return $this->assertionConsumerServiceUri;
  }
  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
}


class_alias(SamlSpConfig::class, 'Google_Service_CloudIdentity_SamlSpConfig');
