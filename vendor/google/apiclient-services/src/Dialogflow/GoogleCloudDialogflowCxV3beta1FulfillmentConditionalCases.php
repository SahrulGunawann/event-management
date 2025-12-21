<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCases extends \Google\Collection
{
  protected $collection_key = 'cases';
  protected $casesType = GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCasesCase::class;
  protected $casesDataType = 'array';

  
  public function setCases($cases)
  {
    $this->cases = $cases;
  }
  
  public function getCases()
  {
    return $this->cases;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCases::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1FulfillmentConditionalCases');
