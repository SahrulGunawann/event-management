<?php


namespace Google\Service\CloudTasks;

class CmekConfig extends \Google\Model
{
  
  public $kmsKey;
  
  public $name;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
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


class_alias(CmekConfig::class, 'Google_Service_CloudTasks_CmekConfig');
