<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfoCustomGenAiModelInfo extends \Google\Model
{
  
  public const CUSTOM_MODEL_TYPE_CUSTOM_MODEL_TYPE_UNSPECIFIED = 'CUSTOM_MODEL_TYPE_UNSPECIFIED';
  
  public const CUSTOM_MODEL_TYPE_VERSIONED_FOUNDATION = 'VERSIONED_FOUNDATION';
  
  public const CUSTOM_MODEL_TYPE_FINE_TUNED = 'FINE_TUNED';
  
  public $baseProcessorVersionId;
  
  public $customModelType;

  
  public function setBaseProcessorVersionId($baseProcessorVersionId)
  {
    $this->baseProcessorVersionId = $baseProcessorVersionId;
  }
  
  public function getBaseProcessorVersionId()
  {
    return $this->baseProcessorVersionId;
  }
  
  public function setCustomModelType($customModelType)
  {
    $this->customModelType = $customModelType;
  }
  
  public function getCustomModelType()
  {
    return $this->customModelType;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfoCustomGenAiModelInfo::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfoCustomGenAiModelInfo');
