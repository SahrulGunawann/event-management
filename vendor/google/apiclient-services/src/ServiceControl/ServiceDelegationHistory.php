<?php


namespace Google\Service\ServiceControl;

class ServiceDelegationHistory extends \Google\Collection
{
  protected $collection_key = 'serviceMetadata';
  
  public $originalPrincipal;
  protected $serviceMetadataType = ServiceMetadata::class;
  protected $serviceMetadataDataType = 'array';

  
  public function setOriginalPrincipal($originalPrincipal)
  {
    $this->originalPrincipal = $originalPrincipal;
  }
  
  public function getOriginalPrincipal()
  {
    return $this->originalPrincipal;
  }
  
  public function setServiceMetadata($serviceMetadata)
  {
    $this->serviceMetadata = $serviceMetadata;
  }
  
  public function getServiceMetadata()
  {
    return $this->serviceMetadata;
  }
}


class_alias(ServiceDelegationHistory::class, 'Google_Service_ServiceControl_ServiceDelegationHistory');
