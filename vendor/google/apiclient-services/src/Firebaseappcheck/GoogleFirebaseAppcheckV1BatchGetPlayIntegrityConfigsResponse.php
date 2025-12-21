<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1BatchGetPlayIntegrityConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'configs';
  protected $configsType = GoogleFirebaseAppcheckV1PlayIntegrityConfig::class;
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


class_alias(GoogleFirebaseAppcheckV1BatchGetPlayIntegrityConfigsResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1BatchGetPlayIntegrityConfigsResponse');
