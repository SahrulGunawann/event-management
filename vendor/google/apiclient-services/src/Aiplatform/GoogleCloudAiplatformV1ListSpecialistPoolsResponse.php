<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListSpecialistPoolsResponse extends \Google\Collection
{
  protected $collection_key = 'specialistPools';
  
  public $nextPageToken;
  protected $specialistPoolsType = GoogleCloudAiplatformV1SpecialistPool::class;
  protected $specialistPoolsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSpecialistPools($specialistPools)
  {
    $this->specialistPools = $specialistPools;
  }
  
  public function getSpecialistPools()
  {
    return $this->specialistPools;
  }
}


class_alias(GoogleCloudAiplatformV1ListSpecialistPoolsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListSpecialistPoolsResponse');
