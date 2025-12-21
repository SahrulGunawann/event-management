<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaPurgeProductsResponse extends \Google\Collection
{
  protected $collection_key = 'purgeSample';
  
  public $purgeCount;
  
  public $purgeSample;

  
  public function setPurgeCount($purgeCount)
  {
    $this->purgeCount = $purgeCount;
  }
  
  public function getPurgeCount()
  {
    return $this->purgeCount;
  }
  
  public function setPurgeSample($purgeSample)
  {
    $this->purgeSample = $purgeSample;
  }
  
  public function getPurgeSample()
  {
    return $this->purgeSample;
  }
}


class_alias(GoogleCloudRetailV2alphaPurgeProductsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaPurgeProductsResponse');
