<?php


namespace Google\Service\AppHub;

class ServiceProperties extends \Google\Model
{
  protected $extendedMetadataType = ExtendedMetadata::class;
  protected $extendedMetadataDataType = 'map';
  protected $functionalTypeType = FunctionalType::class;
  protected $functionalTypeDataType = '';
  
  public $gcpProject;
  protected $identityType = Identity::class;
  protected $identityDataType = '';
  
  public $location;
  protected $registrationTypeType = RegistrationType::class;
  protected $registrationTypeDataType = '';
  
  public $zone;

  
  public function setExtendedMetadata($extendedMetadata)
  {
    $this->extendedMetadata = $extendedMetadata;
  }
  
  public function getExtendedMetadata()
  {
    return $this->extendedMetadata;
  }
  
  public function setFunctionalType(FunctionalType $functionalType)
  {
    $this->functionalType = $functionalType;
  }
  
  public function getFunctionalType()
  {
    return $this->functionalType;
  }
  
  public function setGcpProject($gcpProject)
  {
    $this->gcpProject = $gcpProject;
  }
  
  public function getGcpProject()
  {
    return $this->gcpProject;
  }
  
  public function setIdentity(Identity $identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setRegistrationType(RegistrationType $registrationType)
  {
    $this->registrationType = $registrationType;
  }
  
  public function getRegistrationType()
  {
    return $this->registrationType;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(ServiceProperties::class, 'Google_Service_AppHub_ServiceProperties');
