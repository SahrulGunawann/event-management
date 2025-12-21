<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FulfillmentConditionalCases extends \Google\Collection
{
  protected $collection_key = 'cases';
  protected $casesType = GoogleCloudDialogflowCxV3FulfillmentConditionalCasesCase::class;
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


class_alias(GoogleCloudDialogflowCxV3FulfillmentConditionalCases::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FulfillmentConditionalCases');
