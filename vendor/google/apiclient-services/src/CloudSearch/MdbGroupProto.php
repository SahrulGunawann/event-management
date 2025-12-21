<?php


namespace Google\Service\CloudSearch;

class MdbGroupProto extends \Google\Model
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


class_alias(MdbGroupProto::class, 'Google_Service_CloudSearch_MdbGroupProto');
