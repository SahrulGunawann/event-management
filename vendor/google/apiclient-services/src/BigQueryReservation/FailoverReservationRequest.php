<?php


namespace Google\Service\BigQueryReservation;

class FailoverReservationRequest extends \Google\Model
{
  
  public const FAILOVER_MODE_FAILOVER_MODE_UNSPECIFIED = 'FAILOVER_MODE_UNSPECIFIED';
  
  public const FAILOVER_MODE_SOFT = 'SOFT';
  
  public const FAILOVER_MODE_HARD = 'HARD';
  
  public $failoverMode;

  
  public function setFailoverMode($failoverMode)
  {
    $this->failoverMode = $failoverMode;
  }
  
  public function getFailoverMode()
  {
    return $this->failoverMode;
  }
}


class_alias(FailoverReservationRequest::class, 'Google_Service_BigQueryReservation_FailoverReservationRequest');
