<?php


namespace Google\Service\CloudSearch;

class GaiaUserProto extends \Google\Model
{
  
  public $userId;

  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GaiaUserProto::class, 'Google_Service_CloudSearch_GaiaUserProto');
