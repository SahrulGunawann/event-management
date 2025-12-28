<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListOptimalTrialsResponse extends \Google\Collection
{
  protected $collection_key = 'optimalTrials';
  protected $optimalTrialsType = GoogleCloudAiplatformV1Trial::class;
  protected $optimalTrialsDataType = 'array';

  
  public function setOptimalTrials($optimalTrials)
  {
    $this->optimalTrials = $optimalTrials;
  }
  
  public function getOptimalTrials()
  {
    return $this->optimalTrials;
  }
}


class_alias(GoogleCloudAiplatformV1ListOptimalTrialsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListOptimalTrialsResponse');
