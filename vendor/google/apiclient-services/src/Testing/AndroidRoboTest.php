<?php


namespace Google\Service\Testing;

class AndroidRoboTest extends \Google\Collection
{
  
  public const ROBO_MODE_ROBO_MODE_UNSPECIFIED = 'ROBO_MODE_UNSPECIFIED';
  
  public const ROBO_MODE_ROBO_VERSION_1 = 'ROBO_VERSION_1';
  
  public const ROBO_MODE_ROBO_VERSION_2 = 'ROBO_VERSION_2';
  protected $collection_key = 'startingIntents';
  protected $appApkType = FileReference::class;
  protected $appApkDataType = '';
  protected $appBundleType = AppBundle::class;
  protected $appBundleDataType = '';
  
  public $appInitialActivity;
  
  public $appPackageId;
  
  public $maxDepth;
  
  public $maxSteps;
  protected $roboDirectivesType = RoboDirective::class;
  protected $roboDirectivesDataType = 'array';
  
  public $roboMode;
  protected $roboScriptType = FileReference::class;
  protected $roboScriptDataType = '';
  protected $startingIntentsType = RoboStartingIntent::class;
  protected $startingIntentsDataType = 'array';

  
  public function setAppApk(FileReference $appApk)
  {
    $this->appApk = $appApk;
  }
  
  public function getAppApk()
  {
    return $this->appApk;
  }
  
  public function setAppBundle(AppBundle $appBundle)
  {
    $this->appBundle = $appBundle;
  }
  
  public function getAppBundle()
  {
    return $this->appBundle;
  }
  
  public function setAppInitialActivity($appInitialActivity)
  {
    $this->appInitialActivity = $appInitialActivity;
  }
  
  public function getAppInitialActivity()
  {
    return $this->appInitialActivity;
  }
  
  public function setAppPackageId($appPackageId)
  {
    $this->appPackageId = $appPackageId;
  }
  
  public function getAppPackageId()
  {
    return $this->appPackageId;
  }
  
  public function setMaxDepth($maxDepth)
  {
    $this->maxDepth = $maxDepth;
  }
  
  public function getMaxDepth()
  {
    return $this->maxDepth;
  }
  
  public function setMaxSteps($maxSteps)
  {
    $this->maxSteps = $maxSteps;
  }
  
  public function getMaxSteps()
  {
    return $this->maxSteps;
  }
  
  public function setRoboDirectives($roboDirectives)
  {
    $this->roboDirectives = $roboDirectives;
  }
  
  public function getRoboDirectives()
  {
    return $this->roboDirectives;
  }
  
  public function setRoboMode($roboMode)
  {
    $this->roboMode = $roboMode;
  }
  
  public function getRoboMode()
  {
    return $this->roboMode;
  }
  
  public function setRoboScript(FileReference $roboScript)
  {
    $this->roboScript = $roboScript;
  }
  
  public function getRoboScript()
  {
    return $this->roboScript;
  }
  
  public function setStartingIntents($startingIntents)
  {
    $this->startingIntents = $startingIntents;
  }
  
  public function getStartingIntents()
  {
    return $this->startingIntents;
  }
}


class_alias(AndroidRoboTest::class, 'Google_Service_Testing_AndroidRoboTest');
