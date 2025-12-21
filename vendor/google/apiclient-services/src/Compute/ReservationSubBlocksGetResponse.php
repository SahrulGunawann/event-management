<?php


namespace Google\Service\Compute;

class ReservationSubBlocksGetResponse extends \Google\Model
{
  protected $resourceType = ReservationSubBlock::class;
  protected $resourceDataType = '';

  
  public function setResource(ReservationSubBlock $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(ReservationSubBlocksGetResponse::class, 'Google_Service_Compute_ReservationSubBlocksGetResponse');
