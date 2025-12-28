<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1RecommendationContent extends \Google\Collection
{
  protected $collection_key = 'operationGroups';
  protected $operationGroupsType = GoogleCloudRecommenderV1OperationGroup::class;
  protected $operationGroupsDataType = 'array';
  
  public $overview;

  
  public function setOperationGroups($operationGroups)
  {
    $this->operationGroups = $operationGroups;
  }
  
  public function getOperationGroups()
  {
    return $this->operationGroups;
  }
  
  public function setOverview($overview)
  {
    $this->overview = $overview;
  }
  
  public function getOverview()
  {
    return $this->overview;
  }
}


class_alias(GoogleCloudRecommenderV1RecommendationContent::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1RecommendationContent');
