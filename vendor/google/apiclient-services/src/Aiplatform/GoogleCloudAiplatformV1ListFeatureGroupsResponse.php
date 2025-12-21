<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListFeatureGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'featureGroups';
  protected $featureGroupsType = GoogleCloudAiplatformV1FeatureGroup::class;
  protected $featureGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeatureGroups($featureGroups)
  {
    $this->featureGroups = $featureGroups;
  }
  
  public function getFeatureGroups()
  {
    return $this->featureGroups;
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


class_alias(GoogleCloudAiplatformV1ListFeatureGroupsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListFeatureGroupsResponse');
