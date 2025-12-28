<?php


namespace Google\Service\AndroidPublisher;

class BatchDeletePurchaseOptionsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = DeletePurchaseOptionRequest::class;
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


class_alias(BatchDeletePurchaseOptionsRequest::class, 'Google_Service_AndroidPublisher_BatchDeletePurchaseOptionsRequest');
