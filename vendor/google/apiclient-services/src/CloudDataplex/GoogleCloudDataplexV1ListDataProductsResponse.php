<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListDataProductsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $dataProductsType = GoogleCloudDataplexV1DataProduct::class;
  protected $dataProductsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDataProducts($dataProducts)
  {
    $this->dataProducts = $dataProducts;
  }
  
  public function getDataProducts()
  {
    return $this->dataProducts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(GoogleCloudDataplexV1ListDataProductsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListDataProductsResponse');
