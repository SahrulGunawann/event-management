<?php


namespace Google\Service\Compute;

class ReservationsResizeRequest extends \Google\Model
{
  
  public $specificSkuCount;

  
  public function setSpecificSkuCount($specificSkuCount)
  {
    $this->specificSkuCount = $specificSkuCount;
  }
  
  public function getSpecificSkuCount()
  {
    return $this->specificSkuCount;
  }
}


class_alias(ReservationsResizeRequest::class, 'Google_Service_Compute_ReservationsResizeRequest');
