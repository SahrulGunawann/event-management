<?php


namespace Google\Service\SecurityCommandCenter;

class Source extends \Google\Model
{
  
  public $canonicalName;
  
  public $description;
  
  public $displayName;
  
  public $name;

  
  public function setCanonicalName($canonicalName)
  {
    $this->canonicalName = $canonicalName;
  }
  
  public function getCanonicalName()
  {
    return $this->canonicalName;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(Source::class, 'Google_Service_SecurityCommandCenter_Source');
