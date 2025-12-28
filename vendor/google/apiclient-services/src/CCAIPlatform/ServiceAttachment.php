<?php


namespace Google\Service\CCAIPlatform;

class ServiceAttachment extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ServiceAttachment::class, 'Google_Service_CCAIPlatform_ServiceAttachment');
