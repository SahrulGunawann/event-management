<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QaAnswerAnswerSource extends \Google\Model
{
  
  public const SOURCE_TYPE_SOURCE_TYPE_UNSPECIFIED = 'SOURCE_TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_SYSTEM_GENERATED = 'SYSTEM_GENERATED';
  
  public const SOURCE_TYPE_MANUAL_EDIT = 'MANUAL_EDIT';
  protected $answerValueType = GoogleCloudContactcenterinsightsV1QaAnswerAnswerValue::class;
  protected $answerValueDataType = '';
  
  public $sourceType;

  
  public function setAnswerValue(GoogleCloudContactcenterinsightsV1QaAnswerAnswerValue $answerValue)
  {
    $this->answerValue = $answerValue;
  }
  
  public function getAnswerValue()
  {
    return $this->answerValue;
  }
  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1QaAnswerAnswerSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QaAnswerAnswerSource');
