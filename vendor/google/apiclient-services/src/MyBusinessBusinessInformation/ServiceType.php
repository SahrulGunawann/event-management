<?php


namespace Google\Service\MyBusinessBusinessInformation;

class ServiceType extends \Google\Model
{
  
  public $displayName;
  
  public $serviceTypeId;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setServiceTypeId($serviceTypeId)
  {
    $this->serviceTypeId = $serviceTypeId;
  }
  
  public function getServiceTypeId()
  {
    return $this->serviceTypeId;
  }
}


class_alias(ServiceType::class, 'Google_Service_MyBusinessBusinessInformation_ServiceType');
