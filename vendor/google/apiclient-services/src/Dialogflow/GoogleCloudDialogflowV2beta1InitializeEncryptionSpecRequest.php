<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1InitializeEncryptionSpecRequest extends \Google\Model
{
  protected $encryptionSpecType = GoogleCloudDialogflowV2beta1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';

  
  public function setEncryptionSpec(GoogleCloudDialogflowV2beta1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
}


class_alias(GoogleCloudDialogflowV2beta1InitializeEncryptionSpecRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1InitializeEncryptionSpecRequest');
