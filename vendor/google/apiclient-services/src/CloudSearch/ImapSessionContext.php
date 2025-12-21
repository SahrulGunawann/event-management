<?php


namespace Google\Service\CloudSearch;

class ImapSessionContext extends \Google\Model
{
  
  public $app;
  
  public $deviceType;
  
  public $guidFingerprint;
  
  public $os;
  protected $osVersionType = OsVersion::class;
  protected $osVersionDataType = '';
  protected $possiblyTrimmedModelType = PossiblyTrimmedModel::class;
  protected $possiblyTrimmedModelDataType = '';

  
  public function setApp($app)
  {
    $this->app = $app;
  }
  
  public function getApp()
  {
    return $this->app;
  }
  
  public function setDeviceType($deviceType)
  {
    $this->deviceType = $deviceType;
  }
  
  public function getDeviceType()
  {
    return $this->deviceType;
  }
  
  public function setGuidFingerprint($guidFingerprint)
  {
    $this->guidFingerprint = $guidFingerprint;
  }
  
  public function getGuidFingerprint()
  {
    return $this->guidFingerprint;
  }
  
  public function setOs($os)
  {
    $this->os = $os;
  }
  
  public function getOs()
  {
    return $this->os;
  }
  
  public function setOsVersion(OsVersion $osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setPossiblyTrimmedModel(PossiblyTrimmedModel $possiblyTrimmedModel)
  {
    $this->possiblyTrimmedModel = $possiblyTrimmedModel;
  }
  
  public function getPossiblyTrimmedModel()
  {
    return $this->possiblyTrimmedModel;
  }
}


class_alias(ImapSessionContext::class, 'Google_Service_CloudSearch_ImapSessionContext');
