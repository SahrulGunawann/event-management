<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteAppId extends \Google\Model
{
  
  public $appType;
  
  public $gsuiteAppType;
  
  public $id;

  
  public function setAppType($appType)
  {
    $this->appType = $appType;
  }
  
  public function getAppType()
  {
    return $this->appType;
  }
  
  public function setGsuiteAppType($gsuiteAppType)
  {
    $this->gsuiteAppType = $gsuiteAppType;
  }
  
  public function getGsuiteAppType()
  {
    return $this->gsuiteAppType;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(AppsDynamiteAppId::class, 'Google_Service_CloudSearch_AppsDynamiteAppId');
