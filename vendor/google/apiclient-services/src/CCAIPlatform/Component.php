<?php


namespace Google\Service\CCAIPlatform;

class Component extends \Google\Collection
{
  protected $collection_key = 'serviceAttachmentNames';
  
  public $name;
  
  public $serviceAttachmentNames;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAttachmentNames($serviceAttachmentNames)
  {
    $this->serviceAttachmentNames = $serviceAttachmentNames;
  }
  
  public function getServiceAttachmentNames()
  {
    return $this->serviceAttachmentNames;
  }
}


class_alias(Component::class, 'Google_Service_CCAIPlatform_Component');
