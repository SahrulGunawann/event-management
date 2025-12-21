<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1EncryptionSpec extends \Google\Model
{
  
  public $kmsKey;
  
  public $name;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDialogflowV2beta1EncryptionSpec::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1EncryptionSpec');
