<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1EncryptionConfig extends \Google\Model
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


class_alias(GoogleCloudMlV1EncryptionConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1EncryptionConfig');
