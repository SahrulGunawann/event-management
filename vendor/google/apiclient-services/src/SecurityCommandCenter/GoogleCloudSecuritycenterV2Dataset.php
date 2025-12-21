<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Dataset extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  
  public $source;

  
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
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(GoogleCloudSecuritycenterV2Dataset::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Dataset');
