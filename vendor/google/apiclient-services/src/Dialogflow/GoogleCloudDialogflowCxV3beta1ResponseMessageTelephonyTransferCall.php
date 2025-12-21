<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ResponseMessageTelephonyTransferCall extends \Google\Model
{
  
  public $phoneNumber;

  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ResponseMessageTelephonyTransferCall::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ResponseMessageTelephonyTransferCall');
