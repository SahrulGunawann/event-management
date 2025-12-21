<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCasesCaseCaseContent extends \Google\Model
{
  protected $additionalCasesType = GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCases::class;
  protected $additionalCasesDataType = '';
  protected $messageType = GoogleCloudDialogflowCxV3beta1ResponseMessage::class;
  protected $messageDataType = '';

  
  public function setAdditionalCases(GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCases $additionalCases)
  {
    $this->additionalCases = $additionalCases;
  }
  
  public function getAdditionalCases()
  {
    return $this->additionalCases;
  }
  
  public function setMessage(GoogleCloudDialogflowCxV3beta1ResponseMessage $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCasesCaseCaseContent::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCasesCaseCaseContent');
