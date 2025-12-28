<?php


namespace Google\Service\Compute;

class ManagedInstanceVersion extends \Google\Model
{
  
  public $instanceTemplate;
  
  public $name;

  
  public function setInstanceTemplate($instanceTemplate)
  {
    $this->instanceTemplate = $instanceTemplate;
  }
  
  public function getInstanceTemplate()
  {
    return $this->instanceTemplate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ManagedInstanceVersion::class, 'Google_Service_Compute_ManagedInstanceVersion');
