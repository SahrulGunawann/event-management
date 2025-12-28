<?php


namespace Google\Service\MyBusinessBusinessInformation;

class StructuredServiceItem extends \Google\Model
{
  
  public $description;
  
  public $serviceTypeId;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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


class_alias(StructuredServiceItem::class, 'Google_Service_MyBusinessBusinessInformation_StructuredServiceItem');
