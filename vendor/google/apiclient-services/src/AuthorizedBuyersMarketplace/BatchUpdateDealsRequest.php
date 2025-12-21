<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class BatchUpdateDealsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = UpdateDealRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(BatchUpdateDealsRequest::class, 'Google_Service_AuthorizedBuyersMarketplace_BatchUpdateDealsRequest');
