<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EnvironmentSessionSpec extends \Google\Model
{
  
  public $enableFastStartup;
  
  public $maxIdleDuration;

  
  public function setEnableFastStartup($enableFastStartup)
  {
    $this->enableFastStartup = $enableFastStartup;
  }
  
  public function getEnableFastStartup()
  {
    return $this->enableFastStartup;
  }
  
  public function setMaxIdleDuration($maxIdleDuration)
  {
    $this->maxIdleDuration = $maxIdleDuration;
  }
  
  public function getMaxIdleDuration()
  {
    return $this->maxIdleDuration;
  }
}


class_alias(GoogleCloudDataplexV1EnvironmentSessionSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EnvironmentSessionSpec');
