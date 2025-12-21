<?php


namespace Google\Service\Testing;

class TestSetup extends \Google\Collection
{
  protected $collection_key = 'initialSetupApks';
  protected $accountType = Account::class;
  protected $accountDataType = '';
  protected $additionalApksType = Apk::class;
  protected $additionalApksDataType = 'array';
  
  public $directoriesToPull;
  
  public $dontAutograntPermissions;
  protected $environmentVariablesType = EnvironmentVariable::class;
  protected $environmentVariablesDataType = 'array';
  protected $filesToPushType = DeviceFile::class;
  protected $filesToPushDataType = 'array';
  protected $initialSetupApksType = Apk::class;
  protected $initialSetupApksDataType = 'array';
  
  public $networkProfile;
  protected $systraceType = SystraceSetup::class;
  protected $systraceDataType = '';

  
  public function setAccount(Account $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setAdditionalApks($additionalApks)
  {
    $this->additionalApks = $additionalApks;
  }
  
  public function getAdditionalApks()
  {
    return $this->additionalApks;
  }
  
  public function setDirectoriesToPull($directoriesToPull)
  {
    $this->directoriesToPull = $directoriesToPull;
  }
  
  public function getDirectoriesToPull()
  {
    return $this->directoriesToPull;
  }
  
  public function setDontAutograntPermissions($dontAutograntPermissions)
  {
    $this->dontAutograntPermissions = $dontAutograntPermissions;
  }
  
  public function getDontAutograntPermissions()
  {
    return $this->dontAutograntPermissions;
  }
  
  public function setEnvironmentVariables($environmentVariables)
  {
    $this->environmentVariables = $environmentVariables;
  }
  
  public function getEnvironmentVariables()
  {
    return $this->environmentVariables;
  }
  
  public function setFilesToPush($filesToPush)
  {
    $this->filesToPush = $filesToPush;
  }
  
  public function getFilesToPush()
  {
    return $this->filesToPush;
  }
  
  public function setInitialSetupApks($initialSetupApks)
  {
    $this->initialSetupApks = $initialSetupApks;
  }
  
  public function getInitialSetupApks()
  {
    return $this->initialSetupApks;
  }
  
  public function setNetworkProfile($networkProfile)
  {
    $this->networkProfile = $networkProfile;
  }
  
  public function getNetworkProfile()
  {
    return $this->networkProfile;
  }
  
  public function setSystrace(SystraceSetup $systrace)
  {
    $this->systrace = $systrace;
  }
  
  public function getSystrace()
  {
    return $this->systrace;
  }
}


class_alias(TestSetup::class, 'Google_Service_Testing_TestSetup');
