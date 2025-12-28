<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2SecurityPolicy extends \Google\Model
{
  
  public $name;
  
  public $preview;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreview($preview)
  {
    $this->preview = $preview;
  }
  
  public function getPreview()
  {
    return $this->preview;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudSecuritycenterV2SecurityPolicy::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2SecurityPolicy');
