<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListDataItemsResponse extends \Google\Collection
{
  protected $collection_key = 'dataItems';
  protected $dataItemsType = GoogleCloudDatalabelingV1beta1DataItem::class;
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


class_alias(GoogleCloudDatalabelingV1beta1ListDataItemsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListDataItemsResponse');
