<?php


namespace Google\Service\CloudSearch;

class GaiaGroupProto extends \Google\Model
{
  
  public $groupId;

  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
}


class_alias(GaiaGroupProto::class, 'Google_Service_CloudSearch_GaiaGroupProto');
