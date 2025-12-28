<?php


namespace Google\Service\FirebaseManagement;

class AndroidAppConfig extends \Google\Model
{
  
  public $configFileContents;
  
  public $configFilename;

  
  public function setConfigFileContents($configFileContents)
  {
    $this->configFileContents = $configFileContents;
  }
  
  public function getConfigFileContents()
  {
    return $this->configFileContents;
  }
  
  public function setConfigFilename($configFilename)
  {
    $this->configFilename = $configFilename;
  }
  
  public function getConfigFilename()
  {
    return $this->configFilename;
  }
}


class_alias(AndroidAppConfig::class, 'Google_Service_FirebaseManagement_AndroidAppConfig');
