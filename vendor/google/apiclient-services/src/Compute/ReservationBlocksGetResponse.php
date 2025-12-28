<?php


namespace Google\Service\Compute;

class ReservationBlocksGetResponse extends \Google\Model
{
  protected $resourceType = ReservationBlock::class;
  protected $resourceDataType = '';

  
  public function setResource(ReservationBlock $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(ReservationBlocksGetResponse::class, 'Google_Service_Compute_ReservationBlocksGetResponse');
