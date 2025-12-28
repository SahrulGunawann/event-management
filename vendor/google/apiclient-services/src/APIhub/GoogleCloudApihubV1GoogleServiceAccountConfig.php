<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1GoogleServiceAccountConfig extends \Google\Model
{
  
  public $serviceAccount;

  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(GoogleCloudApihubV1GoogleServiceAccountConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1GoogleServiceAccountConfig');
