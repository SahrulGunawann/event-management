<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookReservationAffinity extends \Google\Collection
{
  
  public const CONSUME_RESERVATION_TYPE_RESERVATION_AFFINITY_TYPE_UNSPECIFIED = 'RESERVATION_AFFINITY_TYPE_UNSPECIFIED';
  
  public const CONSUME_RESERVATION_TYPE_RESERVATION_NONE = 'RESERVATION_NONE';
  
  public const CONSUME_RESERVATION_TYPE_RESERVATION_ANY = 'RESERVATION_ANY';
  
  public const CONSUME_RESERVATION_TYPE_RESERVATION_SPECIFIC = 'RESERVATION_SPECIFIC';
  protected $collection_key = 'values';
  
  public $consumeReservationType;
  
  public $key;
  
  public $values;

  
  public function setConsumeReservationType($consumeReservationType)
  {
    $this->consumeReservationType = $consumeReservationType;
  }
  
  public function getConsumeReservationType()
  {
    return $this->consumeReservationType;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(GoogleCloudAiplatformV1NotebookReservationAffinity::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookReservationAffinity');
