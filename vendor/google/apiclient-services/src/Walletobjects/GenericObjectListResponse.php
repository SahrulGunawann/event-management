<?php


namespace Google\Service\Walletobjects;

class GenericObjectListResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $paginationType = Pagination::class;
  protected $paginationDataType = '';
  protected $resourcesType = GenericObject::class;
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


class_alias(GenericObjectListResponse::class, 'Google_Service_Walletobjects_GenericObjectListResponse');
