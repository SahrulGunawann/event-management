<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2InitializeEncryptionSpecMetadata extends \Google\Model
{
  protected $requestType = GoogleCloudDialogflowV2InitializeEncryptionSpecRequest::class;
  protected $requestDataType = '';

  
  public function setRequest(GoogleCloudDialogflowV2InitializeEncryptionSpecRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
}


class_alias(GoogleCloudDialogflowV2InitializeEncryptionSpecMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2InitializeEncryptionSpecMetadata');
