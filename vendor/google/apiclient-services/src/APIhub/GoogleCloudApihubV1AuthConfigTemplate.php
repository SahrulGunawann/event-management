<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1AuthConfigTemplate extends \Google\Collection
{
  protected $collection_key = 'supportedAuthTypes';
  protected $serviceAccountType = GoogleCloudApihubV1GoogleServiceAccountConfig::class;
  protected $serviceAccountDataType = '';
  
  public $supportedAuthTypes;

  
  public function setServiceAccount(GoogleCloudApihubV1GoogleServiceAccountConfig $serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSupportedAuthTypes($supportedAuthTypes)
  {
    $this->supportedAuthTypes = $supportedAuthTypes;
  }
  
  public function getSupportedAuthTypes()
  {
    return $this->supportedAuthTypes;
  }
}


class_alias(GoogleCloudApihubV1AuthConfigTemplate::class, 'Google_Service_APIhub_GoogleCloudApihubV1AuthConfigTemplate');
