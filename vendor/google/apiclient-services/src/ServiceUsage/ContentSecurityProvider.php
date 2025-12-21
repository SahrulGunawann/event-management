<?php


namespace Google\Service\ServiceUsage;

class ContentSecurityProvider extends \Google\Model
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


class_alias(ContentSecurityProvider::class, 'Google_Service_ServiceUsage_ContentSecurityProvider');
