<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaBatchGetRecaptchaV3ConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'configs';
  protected $configsType = GoogleFirebaseAppcheckV1betaRecaptchaV3Config::class;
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


class_alias(GoogleFirebaseAppcheckV1betaBatchGetRecaptchaV3ConfigsResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaBatchGetRecaptchaV3ConfigsResponse');
