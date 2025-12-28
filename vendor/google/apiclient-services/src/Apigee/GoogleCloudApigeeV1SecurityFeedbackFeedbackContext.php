<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityFeedbackFeedbackContext extends \Google\Collection
{
  
  public const ATTRIBUTE_ATTRIBUTE_UNSPECIFIED = 'ATTRIBUTE_UNSPECIFIED';
  
  public const ATTRIBUTE_ATTRIBUTE_ENVIRONMENTS = 'ATTRIBUTE_ENVIRONMENTS';
  
  public const ATTRIBUTE_ATTRIBUTE_IP_ADDRESS_RANGES = 'ATTRIBUTE_IP_ADDRESS_RANGES';
  protected $collection_key = 'values';
  
  public $attribute;
  
  public $values;

  
  public function setAttribute($attribute)
  {
    $this->attribute = $attribute;
  }
  
  public function getAttribute()
  {
    return $this->attribute;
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


class_alias(GoogleCloudApigeeV1SecurityFeedbackFeedbackContext::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityFeedbackFeedbackContext');
