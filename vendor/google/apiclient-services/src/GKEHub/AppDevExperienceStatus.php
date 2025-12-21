<?php


namespace Google\Service\GKEHub;

class AppDevExperienceStatus extends \Google\Model
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_OK = 'OK';
  
  public const CODE_FAILED = 'FAILED';
  
  public const CODE_UNKNOWN = 'UNKNOWN';
  
  public $code;
  
  public $description;

  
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
}


class_alias(AppDevExperienceStatus::class, 'Google_Service_GKEHub_AppDevExperienceStatus');
