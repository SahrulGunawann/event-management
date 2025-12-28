<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1OperationGroup extends \Google\Collection
{
  protected $collection_key = 'operations';
  protected $operationsType = GoogleCloudRecommenderV1Operation::class;
  protected $operationsDataType = 'array';

  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
}


class_alias(GoogleCloudRecommenderV1OperationGroup::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1OperationGroup');
