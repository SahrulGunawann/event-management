<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListApiProductsResponse extends \Google\Collection
{
  protected $collection_key = 'apiProduct';
  protected $apiProductType = GoogleCloudApigeeV1ApiProduct::class;
  protected $apiProductDataType = 'array';

  
  public function setApiProduct($apiProduct)
  {
    $this->apiProduct = $apiProduct;
  }
  
  public function getApiProduct()
  {
    return $this->apiProduct;
  }
}


class_alias(GoogleCloudApigeeV1ListApiProductsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListApiProductsResponse');
