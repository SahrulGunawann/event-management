<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1SearchCatalogRequest extends \Google\Model
{
  public $orderBy;
  public $pageSize;
  public $pageToken;
  public $query;
  protected $scopeType = GoogleCloudDatacatalogV1beta1SearchCatalogRequestScope::class;
  protected $scopeDataType = '';

  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  public function getPageSize()
  {
    return $this->pageSize;
  }
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  public function getPageToken()
  {
    return $this->pageToken;
  }
  public function setQuery($query)
  {
    $this->query = $query;
  }
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setScope(GoogleCloudDatacatalogV1beta1SearchCatalogRequestScope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1SearchCatalogRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1SearchCatalogRequest');
