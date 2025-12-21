<?php


namespace Google\Service\AppHub;

class DiscoveredService extends \Google\Model
{
  
  public $name;
  protected $servicePropertiesType = ServiceProperties::class;
  protected $servicePropertiesDataType = '';
  protected $serviceReferenceType = ServiceReference::class;
  protected $serviceReferenceDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceProperties(ServiceProperties $serviceProperties)
  {
    $this->serviceProperties = $serviceProperties;
  }
  
  public function getServiceProperties()
  {
    return $this->serviceProperties;
  }
  
  public function setServiceReference(ServiceReference $serviceReference)
  {
    $this->serviceReference = $serviceReference;
  }
  
  public function getServiceReference()
  {
    return $this->serviceReference;
  }
}


class_alias(DiscoveredService::class, 'Google_Service_AppHub_DiscoveredService');
