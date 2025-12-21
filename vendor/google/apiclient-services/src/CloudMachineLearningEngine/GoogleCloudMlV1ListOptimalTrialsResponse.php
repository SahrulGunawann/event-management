<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ListOptimalTrialsResponse extends \Google\Collection
{
  protected $collection_key = 'trials';
  protected $trialsType = GoogleCloudMlV1Trial::class;
  protected $trialsDataType = 'array';

  
  public function setTrials($trials)
  {
    $this->trials = $trials;
  }
  
  public function getTrials()
  {
    return $this->trials;
  }
}


class_alias(GoogleCloudMlV1ListOptimalTrialsResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ListOptimalTrialsResponse');
