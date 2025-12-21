<?php


namespace Google\Service\OSConfig;

class OSPolicyResourcePackageResourceYUM extends \Google\Model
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


class_alias(OSPolicyResourcePackageResourceYUM::class, 'Google_Service_OSConfig_OSPolicyResourcePackageResourceYUM');
