<?php


namespace Google\Service\ManufacturerCenter;

class ListProductCertificationsResponse extends \Google\Collection
{
  protected $collection_key = 'productCertifications';
  
  public $nextPageToken;
  protected $productCertificationsType = ProductCertification::class;
  protected $productCertificationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProductCertifications($productCertifications)
  {
    $this->productCertifications = $productCertifications;
  }
  
  public function getProductCertifications()
  {
    return $this->productCertifications;
  }
}


class_alias(ListProductCertificationsResponse::class, 'Google_Service_ManufacturerCenter_ListProductCertificationsResponse');
