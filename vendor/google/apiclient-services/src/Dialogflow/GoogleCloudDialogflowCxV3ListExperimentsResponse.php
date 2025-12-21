<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListExperimentsResponse extends \Google\Collection
{
  protected $collection_key = 'experiments';
  protected $experimentsType = GoogleCloudDialogflowCxV3Experiment::class;
  protected $experimentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setExperiments($experiments)
  {
    $this->experiments = $experiments;
  }
  
  public function getExperiments()
  {
    return $this->experiments;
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


class_alias(GoogleCloudDialogflowCxV3ListExperimentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListExperimentsResponse');
