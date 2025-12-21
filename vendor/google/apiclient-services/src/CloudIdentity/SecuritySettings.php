<?php


namespace Google\Service\CloudIdentity;

class SecuritySettings extends \Google\Model
{
  protected $memberRestrictionType = MemberRestriction::class;
  protected $memberRestrictionDataType = '';
  
  public $name;

  
  public function setMemberRestriction(MemberRestriction $memberRestriction)
  {
    $this->memberRestriction = $memberRestriction;
  }
  
  public function getMemberRestriction()
  {
    return $this->memberRestriction;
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


class_alias(SecuritySettings::class, 'Google_Service_CloudIdentity_SecuritySettings');
