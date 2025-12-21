<?php


namespace Google\Service\ServiceConsumerManagement;

class SearchTenancyUnitsResponse extends \Google\Collection
{
  protected $collection_key = 'tenancyUnits';
  
  public $nextPageToken;
  protected $tenancyUnitsType = TenancyUnit::class;
  protected $tenancyUnitsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTenancyUnits($tenancyUnits)
  {
    $this->tenancyUnits = $tenancyUnits;
  }
  
  public function getTenancyUnits()
  {
    return $this->tenancyUnits;
  }
}


class_alias(SearchTenancyUnitsResponse::class, 'Google_Service_ServiceConsumerManagement_SearchTenancyUnitsResponse');
