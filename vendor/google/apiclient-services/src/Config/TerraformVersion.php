<?php


namespace Google\Service\Config;

class TerraformVersion extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DEPRECATED = 'DEPRECATED';
  
  public const STATE_OBSOLETE = 'OBSOLETE';
  
  public $deprecateTime;
  
  public $name;
  
  public $obsoleteTime;
  
  public $state;
  
  public $supportTime;

  
  public function setDeprecateTime($deprecateTime)
  {
    $this->deprecateTime = $deprecateTime;
  }
  
  public function getDeprecateTime()
  {
    return $this->deprecateTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObsoleteTime($obsoleteTime)
  {
    $this->obsoleteTime = $obsoleteTime;
  }
  
  public function getObsoleteTime()
  {
    return $this->obsoleteTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSupportTime($supportTime)
  {
    $this->supportTime = $supportTime;
  }
  
  public function getSupportTime()
  {
    return $this->supportTime;
  }
}


class_alias(TerraformVersion::class, 'Google_Service_Config_TerraformVersion');
