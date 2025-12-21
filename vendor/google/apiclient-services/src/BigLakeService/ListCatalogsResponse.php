<?php


namespace Google\Service\BigLakeService;

class ListCatalogsResponse extends \Google\Collection
{
  protected $collection_key = 'catalogs';
  protected $catalogsType = Catalog::class;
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


class_alias(ListCatalogsResponse::class, 'Google_Service_BigLakeService_ListCatalogsResponse');
