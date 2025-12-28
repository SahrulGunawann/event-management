<?php


namespace Google\Service\CloudSearch;

class LdapGroupProto extends \Google\Model
{
  
  public $groupName;

  
  public function setGroupName($groupName)
  {
    $this->groupName = $groupName;
  }
  
  public function getGroupName()
  {
    return $this->groupName;
  }
}


class_alias(LdapGroupProto::class, 'Google_Service_CloudSearch_LdapGroupProto');
