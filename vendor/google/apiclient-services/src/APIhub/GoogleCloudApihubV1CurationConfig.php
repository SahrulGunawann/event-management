<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1CurationConfig extends \Google\Model
{
  
  public const CURATION_TYPE_CURATION_TYPE_UNSPECIFIED = 'CURATION_TYPE_UNSPECIFIED';
  
  public const CURATION_TYPE_DEFAULT_CURATION_FOR_API_METADATA = 'DEFAULT_CURATION_FOR_API_METADATA';
  
  public const CURATION_TYPE_CUSTOM_CURATION_FOR_API_METADATA = 'CUSTOM_CURATION_FOR_API_METADATA';
  
  public $curationType;
  protected $customCurationType = GoogleCloudApihubV1CustomCuration::class;
  protected $customCurationDataType = '';

  
  public function setCurationType($curationType)
  {
    $this->curationType = $curationType;
  }
  
  public function getCurationType()
  {
    return $this->curationType;
  }
  
  public function setCustomCuration(GoogleCloudApihubV1CustomCuration $customCuration)
  {
    $this->customCuration = $customCuration;
  }
  
  public function getCustomCuration()
  {
    return $this->customCuration;
  }
}


class_alias(GoogleCloudApihubV1CurationConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1CurationConfig');
