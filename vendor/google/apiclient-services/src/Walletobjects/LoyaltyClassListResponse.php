<?php


namespace Google\Service\Walletobjects;

class LoyaltyClassListResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $paginationType = Pagination::class;
  protected $paginationDataType = '';
  protected $resourcesType = LoyaltyClass::class;
  protected $resourcesDataType = 'array';

  
  public function setPagination(Pagination $pagination)
  {
    $this->pagination = $pagination;
  }
  
  public function getPagination()
  {
    return $this->pagination;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(LoyaltyClassListResponse::class, 'Google_Service_Walletobjects_LoyaltyClassListResponse');
