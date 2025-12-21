<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListEvaluationItemsResponse extends \Google\Collection
{
  protected $collection_key = 'evaluationItems';
  protected $evaluationItemsType = GoogleCloudAiplatformV1EvaluationItem::class;
  protected $evaluationItemsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEvaluationItems($evaluationItems)
  {
    $this->evaluationItems = $evaluationItems;
  }
  
  public function getEvaluationItems()
  {
    return $this->evaluationItems;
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


class_alias(GoogleCloudAiplatformV1ListEvaluationItemsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListEvaluationItemsResponse');
