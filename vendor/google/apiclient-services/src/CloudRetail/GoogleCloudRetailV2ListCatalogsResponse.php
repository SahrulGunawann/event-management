<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ListCatalogsResponse extends \Google\Collection
{
  protected $collection_key = 'catalogs';
  protected $catalogsType = GoogleCloudRetailV2Catalog::class;
  protected $catalogsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCatalogs($catalogs)
  {
    $this->catalogs = $catalogs;
  }
  
  public function getCatalogs()
  {
    return $this->catalogs;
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


class_alias(GoogleCloudRetailV2ListCatalogsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ListCatalogsResponse');
