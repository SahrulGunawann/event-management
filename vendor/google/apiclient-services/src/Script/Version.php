<?php


namespace Google\Service\Script;

class Version extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $scriptId;
  
  public $versionNumber;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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


class_alias(Version::class, 'Google_Service_Script_Version');
