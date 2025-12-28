<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FulfillmentConditionalCasesCaseCaseContent extends \Google\Model
{
  protected $additionalCasesType = GoogleCloudDialogflowCxV3FulfillmentConditionalCases::class;
  protected $additionalCasesDataType = '';
  protected $messageType = GoogleCloudDialogflowCxV3ResponseMessage::class;
  protected $messageDataType = '';

  
  public function setAdditionalCases(GoogleCloudDialogflowCxV3FulfillmentConditionalCases $additionalCases)
  {
    $this->additionalCases = $additionalCases;
  }
  
  public function getAdditionalCases()
  {
    return $this->additionalCases;
  }
  
  public function setMessage(GoogleCloudDialogflowCxV3ResponseMessage $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(GoogleCloudDialogflowCxV3FulfillmentConditionalCasesCaseCaseContent::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FulfillmentConditionalCasesCaseCaseContent');
