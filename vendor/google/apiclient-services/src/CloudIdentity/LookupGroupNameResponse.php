<?php


namespace Google\Service\CloudIdentity;

class LookupGroupNameResponse extends \Google\Model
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


class_alias(LookupGroupNameResponse::class, 'Google_Service_CloudIdentity_LookupGroupNameResponse');
