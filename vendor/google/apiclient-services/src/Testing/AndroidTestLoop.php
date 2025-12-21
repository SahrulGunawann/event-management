<?php


namespace Google\Service\Testing;

class AndroidTestLoop extends \Google\Collection
{
  protected $collection_key = 'scenarios';
  protected $appApkType = FileReference::class;
  protected $appApkDataType = '';
  protected $appBundleType = AppBundle::class;
  protected $appBundleDataType = '';
  
  public $appPackageId;
  
  public $scenarioLabels;
  
  public $scenarios;

  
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
  
  public function setAppPackageId($appPackageId)
  {
    $this->appPackageId = $appPackageId;
  }
  
  public function getAppPackageId()
  {
    return $this->appPackageId;
  }
  
  public function setScenarioLabels($scenarioLabels)
  {
    $this->scenarioLabels = $scenarioLabels;
  }
  
  public function getScenarioLabels()
  {
    return $this->scenarioLabels;
  }
  
  public function setScenarios($scenarios)
  {
    $this->scenarios = $scenarios;
  }
  
  public function getScenarios()
  {
    return $this->scenarios;
  }
}


class_alias(AndroidTestLoop::class, 'Google_Service_Testing_AndroidTestLoop');
