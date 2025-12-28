<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1ResponseMessageTelephonyTransferCall extends \Google\Model
{
  
  public $phoneNumber;
  
  public $sipUri;

  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setSipUri($sipUri)
  {
    $this->sipUri = $sipUri;
  }
  
  public function getSipUri()
  {
    return $this->sipUri;
  }
}


class_alias(GoogleCloudDialogflowV2beta1ResponseMessageTelephonyTransferCall::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1ResponseMessageTelephonyTransferCall');
