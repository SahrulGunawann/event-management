<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ServiceAccountSpec extends \Google\Model
{
  
  public $enableCustomServiceAccount;
  
  public $serviceAccount;

  
  public function setEnableCustomServiceAccount($enableCustomServiceAccount)
  {
    $this->enableCustomServiceAccount = $enableCustomServiceAccount;
  }
  
  public function getEnableCustomServiceAccount()
  {
    return $this->enableCustomServiceAccount;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(GoogleCloudAiplatformV1ServiceAccountSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ServiceAccountSpec');
