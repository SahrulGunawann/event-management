<?php


namespace Google\Service\Dfareporting;

class Browser extends \Google\Model
{
  
  public $browserVersionId;
  
  public $dartId;
  
  public $kind;
  
  public $majorVersion;
  
  public $minorVersion;
  
  public $name;

  
  public function setBrowserVersionId($browserVersionId)
  {
    $this->browserVersionId = $browserVersionId;
  }
  
  public function getBrowserVersionId()
  {
    return $this->browserVersionId;
  }
  
  public function setDartId($dartId)
  {
    $this->dartId = $dartId;
  }
  
  public function getDartId()
  {
    return $this->dartId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMajorVersion($majorVersion)
  {
    $this->majorVersion = $majorVersion;
  }
  
  public function getMajorVersion()
  {
    return $this->majorVersion;
  }
  
  public function setMinorVersion($minorVersion)
  {
    $this->minorVersion = $minorVersion;
  }
  
  public function getMinorVersion()
  {
    return $this->minorVersion;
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


class_alias(Browser::class, 'Google_Service_Dfareporting_Browser');
