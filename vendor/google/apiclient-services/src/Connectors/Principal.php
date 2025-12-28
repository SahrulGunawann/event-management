<?php


namespace Google\Service\Connectors;

class Principal extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "groupId" => "group_id",
        "userId" => "user_id",
  ];
  
  public $groupId;
  
  public $userId;

  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(Principal::class, 'Google_Service_Connectors_Principal');
