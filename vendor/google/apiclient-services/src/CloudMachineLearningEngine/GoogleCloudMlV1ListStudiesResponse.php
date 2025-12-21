<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ListStudiesResponse extends \Google\Collection
{
  protected $collection_key = 'studies';
  protected $studiesType = GoogleCloudMlV1Study::class;
  protected $studiesDataType = 'array';

  
  public function setStudies($studies)
  {
    $this->studies = $studies;
  }
  
  public function getStudies()
  {
    return $this->studies;
  }
}


class_alias(GoogleCloudMlV1ListStudiesResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ListStudiesResponse');
