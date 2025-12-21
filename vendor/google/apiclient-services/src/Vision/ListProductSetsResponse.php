<?php


namespace Google\Service\Vision;

class ListProductSetsResponse extends \Google\Collection
{
  protected $collection_key = 'productSets';
  
  public $nextPageToken;
  protected $productSetsType = ProductSet::class;
  protected $productSetsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProductSets($productSets)
  {
    $this->productSets = $productSets;
  }
  
  public function getProductSets()
  {
    return $this->productSets;
  }
}


class_alias(ListProductSetsResponse::class, 'Google_Service_Vision_ListProductSetsResponse');
