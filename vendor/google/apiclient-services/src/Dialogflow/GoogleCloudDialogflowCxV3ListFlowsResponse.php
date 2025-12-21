<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListFlowsResponse extends \Google\Collection
{
  protected $collection_key = 'flows';
  protected $flowsType = GoogleCloudDialogflowCxV3Flow::class;
  protected $flowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFlows($flows)
  {
    $this->flows = $flows;
  }
  
  public function getFlows()
  {
    return $this->flows;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListFlowsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListFlowsResponse');
