<?php


namespace Google\Service\Compute;

class BulkZoneSetLabelsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = BulkSetLabelsRequest::class;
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


class_alias(BulkZoneSetLabelsRequest::class, 'Google_Service_Compute_BulkZoneSetLabelsRequest');
