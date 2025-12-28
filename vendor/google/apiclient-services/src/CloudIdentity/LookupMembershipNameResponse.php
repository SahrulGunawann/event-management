<?php


namespace Google\Service\CloudIdentity;

class LookupMembershipNameResponse extends \Google\Model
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


class_alias(LookupMembershipNameResponse::class, 'Google_Service_CloudIdentity_LookupMembershipNameResponse');
