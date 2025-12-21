<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1Capability extends \Google\Collection
{
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  public const TYPE_TRAINING = 'TRAINING';
  public const TYPE_BATCH_PREDICTION = 'BATCH_PREDICTION';
  public const TYPE_ONLINE_PREDICTION = 'ONLINE_PREDICTION';
  protected $collection_key = 'availableAccelerators';
  
  public $availableAccelerators;
  
  public $type;

  
  public function setAvailableAccelerators($availableAccelerators)
  {
    $this->availableAccelerators = $availableAccelerators;
  }
  
  public function getAvailableAccelerators()
  {
    return $this->availableAccelerators;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudMlV1Capability::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1Capability');
