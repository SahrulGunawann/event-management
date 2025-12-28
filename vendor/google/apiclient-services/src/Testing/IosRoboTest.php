<?php


namespace Google\Service\Testing;

class IosRoboTest extends \Google\Model
{
  
  public $appBundleId;
  protected $appIpaType = FileReference::class;
  protected $appIpaDataType = '';
  protected $roboScriptType = FileReference::class;
  protected $roboScriptDataType = '';

  
  public function setAppBundleId($appBundleId)
  {
    $this->appBundleId = $appBundleId;
  }
  
  public function getAppBundleId()
  {
    return $this->appBundleId;
  }
  
  public function setAppIpa(FileReference $appIpa)
  {
    $this->appIpa = $appIpa;
  }
  
  public function getAppIpa()
  {
    return $this->appIpa;
  }
  
  public function setRoboScript(FileReference $roboScript)
  {
    $this->roboScript = $roboScript;
  }
  
  public function getRoboScript()
  {
    return $this->roboScript;
  }
}


class_alias(IosRoboTest::class, 'Google_Service_Testing_IosRoboTest');
