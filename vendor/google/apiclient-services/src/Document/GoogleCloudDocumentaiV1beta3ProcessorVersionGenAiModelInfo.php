<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfo extends \Google\Model
{
  protected $customGenAiModelInfoType = GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfoCustomGenAiModelInfo::class;
  protected $customGenAiModelInfoDataType = '';
  protected $foundationGenAiModelInfoType = GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfoFoundationGenAiModelInfo::class;
  protected $foundationGenAiModelInfoDataType = '';

  
  public function setCustomGenAiModelInfo(GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfoCustomGenAiModelInfo $customGenAiModelInfo)
  {
    $this->customGenAiModelInfo = $customGenAiModelInfo;
  }
  
  public function getCustomGenAiModelInfo()
  {
    return $this->customGenAiModelInfo;
  }
  
  public function setFoundationGenAiModelInfo(GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfoFoundationGenAiModelInfo $foundationGenAiModelInfo)
  {
    $this->foundationGenAiModelInfo = $foundationGenAiModelInfo;
  }
  
  public function getFoundationGenAiModelInfo()
  {
    return $this->foundationGenAiModelInfo;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfo::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3ProcessorVersionGenAiModelInfo');
