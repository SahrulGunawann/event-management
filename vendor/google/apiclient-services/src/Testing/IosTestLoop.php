<?php


namespace Google\Service\Testing;

class IosTestLoop extends \Google\Collection
{
  protected $collection_key = 'scenarios';
  
  public $appBundleId;
  protected $appIpaType = FileReference::class;
  protected $appIpaDataType = '';
  
  public $scenarios;

  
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
  
  public function setScenarios($scenarios)
  {
    $this->scenarios = $scenarios;
  }
  
  public function getScenarios()
  {
    return $this->scenarios;
  }
}


class_alias(IosTestLoop::class, 'Google_Service_Testing_IosTestLoop');
