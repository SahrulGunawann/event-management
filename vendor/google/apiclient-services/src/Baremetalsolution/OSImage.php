<?php


namespace Google\Service\Baremetalsolution;

class OSImage extends \Google\Collection
{
  protected $collection_key = 'supportedNetworkTemplates';
  
  public $applicableInstanceTypes;
  
  public $code;
  
  public $description;
  
  public $name;
  
  public $supportedNetworkTemplates;

  
  public function setApplicableInstanceTypes($applicableInstanceTypes)
  {
    $this->applicableInstanceTypes = $applicableInstanceTypes;
  }
  
  public function getApplicableInstanceTypes()
  {
    return $this->applicableInstanceTypes;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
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
  
  public function setSupportedNetworkTemplates($supportedNetworkTemplates)
  {
    $this->supportedNetworkTemplates = $supportedNetworkTemplates;
  }
  
  public function getSupportedNetworkTemplates()
  {
    return $this->supportedNetworkTemplates;
  }
}


class_alias(OSImage::class, 'Google_Service_Baremetalsolution_OSImage');
