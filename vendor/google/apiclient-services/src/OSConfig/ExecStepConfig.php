<?php


namespace Google\Service\OSConfig;

class ExecStepConfig extends \Google\Collection
{
  protected $collection_key = 'allowedSuccessCodes';
  
  public $allowedSuccessCodes;
  protected $gcsObjectType = GcsObject::class;
  protected $gcsObjectDataType = '';
  
  public $interpreter;
  
  public $localPath;

  
  public function setAllowedSuccessCodes($allowedSuccessCodes)
  {
    $this->allowedSuccessCodes = $allowedSuccessCodes;
  }
  
  public function getAllowedSuccessCodes()
  {
    return $this->allowedSuccessCodes;
  }
  
  public function setGcsObject(GcsObject $gcsObject)
  {
    $this->gcsObject = $gcsObject;
  }
  
  public function getGcsObject()
  {
    return $this->gcsObject;
  }
  
  public function setInterpreter($interpreter)
  {
    $this->interpreter = $interpreter;
  }
  
  public function getInterpreter()
  {
    return $this->interpreter;
  }
  
  public function setLocalPath($localPath)
  {
    $this->localPath = $localPath;
  }
  
  public function getLocalPath()
  {
    return $this->localPath;
  }
}


class_alias(ExecStepConfig::class, 'Google_Service_OSConfig_ExecStepConfig');
