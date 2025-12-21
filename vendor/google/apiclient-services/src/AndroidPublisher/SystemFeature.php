<?php


namespace Google\Service\AndroidPublisher;

class SystemFeature extends \Google\Model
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


class_alias(SystemFeature::class, 'Google_Service_AndroidPublisher_SystemFeature');
