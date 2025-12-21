<?php


namespace Google\Service\RealTimeBidding;

class BatchApprovePublisherConnectionsRequest extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(BatchApprovePublisherConnectionsRequest::class, 'Google_Service_RealTimeBidding_BatchApprovePublisherConnectionsRequest');
