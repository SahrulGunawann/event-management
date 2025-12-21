<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ShieldedVmConfig extends \Google\Model
{
  
  public $enableSecureBoot;

  
  public function setEnableSecureBoot($enableSecureBoot)
  {
    $this->enableSecureBoot = $enableSecureBoot;
  }
  
  public function getEnableSecureBoot()
  {
    return $this->enableSecureBoot;
  }
}


class_alias(GoogleCloudAiplatformV1ShieldedVmConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ShieldedVmConfig');
