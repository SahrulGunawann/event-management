<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaBatchGetRecaptchaConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'configs';
  protected $configsType = GoogleFirebaseAppcheckV1betaRecaptchaConfig::class;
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


class_alias(GoogleFirebaseAppcheckV1betaBatchGetRecaptchaConfigsResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaBatchGetRecaptchaConfigsResponse');
