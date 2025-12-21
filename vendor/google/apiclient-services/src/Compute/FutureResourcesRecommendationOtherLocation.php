<?php


namespace Google\Service\Compute;

class FutureResourcesRecommendationOtherLocation extends \Google\Model
{
  
  public const STATUS_CONDITIONS_NOT_MET = 'CONDITIONS_NOT_MET';
  
  public const STATUS_NOT_SUPPORTED = 'NOT_SUPPORTED';
  
  public const STATUS_NO_CAPACITY = 'NO_CAPACITY';
  
  public const STATUS_OTHER_LOCATION_STATUS_UNDEFINED = 'OTHER_LOCATION_STATUS_UNDEFINED';
  
  public const STATUS_RECOMMENDED = 'RECOMMENDED';
  
  public $details;
  
  public $status;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(FutureResourcesRecommendationOtherLocation::class, 'Google_Service_Compute_FutureResourcesRecommendationOtherLocation');
