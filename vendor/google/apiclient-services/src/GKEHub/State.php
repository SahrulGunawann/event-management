<?php


namespace Google\Service\GKEHub;

class State extends \Google\Model
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_OK = 'OK';
  
  public const CODE_WARNING = 'WARNING';
  
  public const CODE_ERROR = 'ERROR';
  
  public $code;
  
  public $description;
  
  public $updateTime;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(State::class, 'Google_Service_GKEHub_State');
