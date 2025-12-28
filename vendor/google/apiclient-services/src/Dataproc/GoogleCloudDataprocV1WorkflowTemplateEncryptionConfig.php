<?php


namespace Google\Service\Dataproc;

class GoogleCloudDataprocV1WorkflowTemplateEncryptionConfig extends \Google\Model
{
  
  public $kmsKey;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
}


class_alias(GoogleCloudDataprocV1WorkflowTemplateEncryptionConfig::class, 'Google_Service_Dataproc_GoogleCloudDataprocV1WorkflowTemplateEncryptionConfig');
