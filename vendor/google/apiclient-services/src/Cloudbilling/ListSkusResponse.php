<?php


namespace Google\Service\Cloudbilling;

class ListSkusResponse extends \Google\Collection
{
  protected $collection_key = 'skus';
  
  public $nextPageToken;
  protected $skusType = Sku::class;
  protected $skusDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSkus($skus)
  {
    $this->skus = $skus;
  }
  
  public function getSkus()
  {
    return $this->skus;
  }
}


class_alias(ListSkusResponse::class, 'Google_Service_Cloudbilling_ListSkusResponse');
