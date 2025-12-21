<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2InitializeEncryptionSpecRequest extends \Google\Model
{
  protected $encryptionSpecType = GoogleCloudDialogflowV2EncryptionSpec::class;
  protected $encryptionSpecDataType = '';

  
  public function setEncryptionSpec(GoogleCloudDialogflowV2EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
}


class_alias(GoogleCloudDialogflowV2InitializeEncryptionSpecRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2InitializeEncryptionSpecRequest');
