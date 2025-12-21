<?php


namespace Google\Service\CloudSearch;

class MdbUserProto extends \Google\Model
{
  
  public $gaiaId;
  
  public $userName;

  
  public function setGaiaId($gaiaId)
  {
    $this->gaiaId = $gaiaId;
  }
  
  public function getGaiaId()
  {
    return $this->gaiaId;
  }
  
  public function setUserName($userName)
  {
    $this->userName = $userName;
  }
  
  public function getUserName()
  {
    return $this->userName;
  }
}


class_alias(MdbUserProto::class, 'Google_Service_CloudSearch_MdbUserProto');
