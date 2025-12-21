<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1AccessControlList extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $accessesType = GoogleCloudAssetV1Access::class;
  protected $accessesDataType = 'array';
  protected $conditionEvaluationType = ConditionEvaluation::class;
  protected $conditionEvaluationDataType = '';
  protected $resourceEdgesType = GoogleCloudAssetV1Edge::class;
  protected $resourceEdgesDataType = 'array';
  protected $resourcesType = GoogleCloudAssetV1Resource::class;
  protected $resourcesDataType = 'array';

  
  public function setAccesses($accesses)
  {
    $this->accesses = $accesses;
  }
  
  public function getAccesses()
  {
    return $this->accesses;
  }
  
  public function setConditionEvaluation(ConditionEvaluation $conditionEvaluation)
  {
    $this->conditionEvaluation = $conditionEvaluation;
  }
  
  public function getConditionEvaluation()
  {
    return $this->conditionEvaluation;
  }
  
  public function setResourceEdges($resourceEdges)
  {
    $this->resourceEdges = $resourceEdges;
  }
  
  public function getResourceEdges()
  {
    return $this->resourceEdges;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(GoogleCloudAssetV1AccessControlList::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1AccessControlList');
