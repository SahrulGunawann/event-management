<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1BatchGetRecaptchaV3ConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'configs';
  protected $configsType = GoogleFirebaseAppcheckV1RecaptchaV3Config::class;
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


class_alias(GoogleFirebaseAppcheckV1BatchGetRecaptchaV3ConfigsResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1BatchGetRecaptchaV3ConfigsResponse');
