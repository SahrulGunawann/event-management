<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EncryptionSpec extends \Google\Model
{
  
  public $kmsKeyName;

  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
}


class_alias(GoogleCloudAiplatformV1EncryptionSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EncryptionSpec');
