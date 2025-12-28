<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1InitializeEncryptionSpecMetadata extends \Google\Model
{
  protected $requestType = GoogleCloudDialogflowV2beta1InitializeEncryptionSpecRequest::class;
  protected $requestDataType = '';

  
  public function setRequest(GoogleCloudDialogflowV2beta1InitializeEncryptionSpecRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudDialogflowV2beta1InitializeEncryptionSpecMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1InitializeEncryptionSpecMetadata');
