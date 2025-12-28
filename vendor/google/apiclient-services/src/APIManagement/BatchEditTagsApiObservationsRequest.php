<?php


namespace Google\Service\APIManagement;

class BatchEditTagsApiObservationsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = EditTagsApiObservationsRequest::class;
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


class_alias(BatchEditTagsApiObservationsRequest::class, 'Google_Service_APIManagement_BatchEditTagsApiObservationsRequest');
