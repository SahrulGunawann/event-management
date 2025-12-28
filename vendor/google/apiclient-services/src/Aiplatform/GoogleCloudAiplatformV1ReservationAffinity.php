<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReservationAffinity extends \Google\Collection
{
  
  public const RESERVATION_AFFINITY_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const RESERVATION_AFFINITY_TYPE_NO_RESERVATION = 'NO_RESERVATION';
  
  public const RESERVATION_AFFINITY_TYPE_ANY_RESERVATION = 'ANY_RESERVATION';
  
  public const RESERVATION_AFFINITY_TYPE_SPECIFIC_RESERVATION = 'SPECIFIC_RESERVATION';
  protected $collection_key = 'values';
  
  public $key;
  
  public $reservationAffinityType;
  
  public $values;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setReservationAffinityType($reservationAffinityType)
  {
    $this->reservationAffinityType = $reservationAffinityType;
  }
  
  public function getReservationAffinityType()
  {
    return $this->reservationAffinityType;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAiplatformV1ReservationAffinity::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReservationAffinity');
