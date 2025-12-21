<?php


namespace Google\Service\Testing;

class AndroidInstrumentationTest extends \Google\Collection
{
  
  public const ORCHESTRATOR_OPTION_ORCHESTRATOR_OPTION_UNSPECIFIED = 'ORCHESTRATOR_OPTION_UNSPECIFIED';
  
  public const ORCHESTRATOR_OPTION_USE_ORCHESTRATOR = 'USE_ORCHESTRATOR';
  
  public const ORCHESTRATOR_OPTION_DO_NOT_USE_ORCHESTRATOR = 'DO_NOT_USE_ORCHESTRATOR';
  protected $collection_key = 'testTargets';
  protected $appApkType = FileReference::class;
  protected $appApkDataType = '';
  protected $appBundleType = AppBundle::class;
  protected $appBundleDataType = '';
  
  public $appPackageId;
  
  public $orchestratorOption;
  protected $shardingOptionType = ShardingOption::class;
  protected $shardingOptionDataType = '';
  protected $testApkType = FileReference::class;
  protected $testApkDataType = '';
  
  public $testPackageId;
  
  public $testRunnerClass;
  
  public $testTargets;

  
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
  
  public function setOrchestratorOption($orchestratorOption)
  {
    $this->orchestratorOption = $orchestratorOption;
  }
  
  public function getOrchestratorOption()
  {
    return $this->orchestratorOption;
  }
  
  public function setShardingOption(ShardingOption $shardingOption)
  {
    $this->shardingOption = $shardingOption;
  }
  
  public function getShardingOption()
  {
    return $this->shardingOption;
  }
  
  public function setTestApk(FileReference $testApk)
  {
    $this->testApk = $testApk;
  }
  
  public function getTestApk()
  {
    return $this->testApk;
  }
  
  public function setTestPackageId($testPackageId)
  {
    $this->testPackageId = $testPackageId;
  }
  
  public function getTestPackageId()
  {
    return $this->testPackageId;
  }
  
  public function setTestRunnerClass($testRunnerClass)
  {
    $this->testRunnerClass = $testRunnerClass;
  }
  
  public function getTestRunnerClass()
  {
    return $this->testRunnerClass;
  }
  
  public function setTestTargets($testTargets)
  {
    $this->testTargets = $testTargets;
  }
  
  public function getTestTargets()
  {
    return $this->testTargets;
  }
}


class_alias(AndroidInstrumentationTest::class, 'Google_Service_Testing_AndroidInstrumentationTest');
