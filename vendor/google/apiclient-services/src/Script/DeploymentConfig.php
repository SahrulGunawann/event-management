<?php


namespace Google\Service\Script;

class DeploymentConfig extends \Google\Model
{
  
  public $description;
  
  public $manifestFileName;
  
  public $scriptId;
  
  public $versionNumber;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setManifestFileName($manifestFileName)
  {
    $this->manifestFileName = $manifestFileName;
  }
  
  public function getManifestFileName()
  {
    return $this->manifestFileName;
  }
  
  public function setScriptId($scriptId)
  {
    $this->scriptId = $scriptId;
  }
  
  public function getScriptId()
  {
    return $this->scriptId;
  }
  
  public function setVersionNumber($versionNumber)
  {
    $this->versionNumber = $versionNumber;
  }
  
  public function getVersionNumber()
  {
    return $this->versionNumber;
  }
}


class_alias(DeploymentConfig::class, 'Google_Service_Script_DeploymentConfig');
