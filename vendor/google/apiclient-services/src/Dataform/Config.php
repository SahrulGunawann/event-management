<?php


namespace Google\Service\Dataform;

class Config extends \Google\Model
{
  
  public $defaultKmsKeyName;
  
  public $internalMetadata;
  
  public $name;

  
  public function setDefaultKmsKeyName($defaultKmsKeyName)
  {
    $this->defaultKmsKeyName = $defaultKmsKeyName;
  }
  
  public function getDefaultKmsKeyName()
  {
    return $this->defaultKmsKeyName;
  }
  
  public function setInternalMetadata($internalMetadata)
  {
    $this->internalMetadata = $internalMetadata;
  }
  
  public function getInternalMetadata()
  {
    return $this->internalMetadata;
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


class_alias(Config::class, 'Google_Service_Dataform_Config');
