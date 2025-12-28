<?php


namespace Google\Service\CloudScheduler;

class CmekConfig extends \Google\Model
{
  
  public $kmsKeyName;
  
  public $name;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CmekConfig::class, 'Google_Service_CloudScheduler_CmekConfig');
