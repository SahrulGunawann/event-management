<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListGeneratorsResponse extends \Google\Collection
{
  protected $collection_key = 'generators';
  protected $generatorsType = GoogleCloudDialogflowCxV3Generator::class;
  protected $generatorsDataType = 'array';
  
  public $nextPageToken;

  
  public function setGenerators($generators)
  {
    $this->generators = $generators;
  }
  
  public function getGenerators()
  {
    return $this->generators;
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


class_alias(GoogleCloudDialogflowCxV3ListGeneratorsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListGeneratorsResponse');
