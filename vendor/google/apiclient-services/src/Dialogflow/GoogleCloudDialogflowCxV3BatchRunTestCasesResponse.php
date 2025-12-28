<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3BatchRunTestCasesResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $resultsType = GoogleCloudDialogflowCxV3TestCaseResult::class;
  protected $resultsDataType = 'array';

  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(GoogleCloudDialogflowCxV3BatchRunTestCasesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3BatchRunTestCasesResponse');
