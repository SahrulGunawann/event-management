<?php


namespace Google\Service\Connectors;

class Connector extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $documentationUri;
  
  public $externalUri;
  
  public $labels;
  
  public $launchStage;
  
  public $name;
  
  public $updateTime;
  
  public $webAssetsLocation;

  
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocumentationUri($documentationUri)
  {
    $this->documentationUri = $documentationUri;
  }
  
  public function getDocumentationUri()
  {
    return $this->documentationUri;
  }
  
  public function setExternalUri($externalUri)
  {
    $this->externalUri = $externalUri;
  }
  
  public function getExternalUri()
  {
    return $this->externalUri;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLaunchStage($launchStage)
  {
    $this->launchStage = $launchStage;
  }
  
  public function getLaunchStage()
  {
    return $this->launchStage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWebAssetsLocation($webAssetsLocation)
  {
    $this->webAssetsLocation = $webAssetsLocation;
  }
  
  public function getWebAssetsLocation()
  {
    return $this->webAssetsLocation;
  }
}


class_alias(Connector::class, 'Google_Service_Connectors_Connector');
