<?php


namespace Google\Service\APIManagement;

class BatchEditTagsApiObservationsResponse extends \Google\Collection
{
  protected $collection_key = 'apiObservations';
  protected $apiObservationsType = ApiObservation::class;
  protected $apiObservationsDataType = 'array';

  
  public function setApiObservations($apiObservations)
  {
    $this->apiObservations = $apiObservations;
  }
  
  public function getApiObservations()
  {
    return $this->apiObservations;
  }
}


class_alias(BatchEditTagsApiObservationsResponse::class, 'Google_Service_APIManagement_BatchEditTagsApiObservationsResponse');
