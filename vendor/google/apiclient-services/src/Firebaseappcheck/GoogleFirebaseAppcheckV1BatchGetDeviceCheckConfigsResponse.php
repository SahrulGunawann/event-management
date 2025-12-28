<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1BatchGetDeviceCheckConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'configs';
  protected $configsType = GoogleFirebaseAppcheckV1DeviceCheckConfig::class;
  protected $configsDataType = 'array';

  
  public function setConfigs($configs)
  {
    $this->configs = $configs;
  }
  
  public function getConfigs()
  {
    return $this->configs;
  }
}


class_alias(GoogleFirebaseAppcheckV1BatchGetDeviceCheckConfigsResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1BatchGetDeviceCheckConfigsResponse');
