<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListDataItemsResponse extends \Google\Collection
{
  protected $collection_key = 'dataItems';
  protected $dataItemsType = GoogleCloudAiplatformV1DataItem::class;
  protected $dataItemsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataItems($dataItems)
  {
    $this->dataItems = $dataItems;
  }
  
  public function getDataItems()
  {
    return $this->dataItems;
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


class_alias(GoogleCloudAiplatformV1ListDataItemsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListDataItemsResponse');
