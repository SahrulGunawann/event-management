<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchDataItemsResponse extends \Google\Collection
{
  protected $collection_key = 'dataItemViews';
  protected $dataItemViewsType = GoogleCloudAiplatformV1DataItemView::class;
  protected $dataItemViewsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataItemViews($dataItemViews)
  {
    $this->dataItemViews = $dataItemViews;
  }
  
  public function getDataItemViews()
  {
    return $this->dataItemViews;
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


class_alias(GoogleCloudAiplatformV1SearchDataItemsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchDataItemsResponse');
