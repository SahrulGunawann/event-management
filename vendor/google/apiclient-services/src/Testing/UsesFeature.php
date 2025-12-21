<?php


namespace Google\Service\Testing;

class UsesFeature extends \Google\Model
{
  
  public $isRequired;
  
  public $name;

  
  public function setIsRequired($isRequired)
  {
    $this->isRequired = $isRequired;
  }
  
  public function getIsRequired()
  {
    return $this->isRequired;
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


class_alias(UsesFeature::class, 'Google_Service_Testing_UsesFeature');
