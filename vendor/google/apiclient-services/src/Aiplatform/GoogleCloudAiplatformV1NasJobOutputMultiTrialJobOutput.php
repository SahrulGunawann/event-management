<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasJobOutputMultiTrialJobOutput extends \Google\Collection
{
  protected $collection_key = 'trainTrials';
  protected $searchTrialsType = GoogleCloudAiplatformV1NasTrial::class;
  protected $searchTrialsDataType = 'array';
  protected $trainTrialsType = GoogleCloudAiplatformV1NasTrial::class;
  protected $trainTrialsDataType = 'array';

  
  public function setSearchTrials($searchTrials)
  {
    $this->searchTrials = $searchTrials;
  }
  
  public function getSearchTrials()
  {
    return $this->searchTrials;
  }
  
  public function setTrainTrials($trainTrials)
  {
    $this->trainTrials = $trainTrials;
  }
  
  public function getTrainTrials()
  {
    return $this->trainTrials;
  }
}


class_alias(GoogleCloudAiplatformV1NasJobOutputMultiTrialJobOutput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasJobOutputMultiTrialJobOutput');
