<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfo extends \Google\Model
{
  protected $customGenAiModelInfoType = GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfoCustomGenAiModelInfo::class;
  protected $customGenAiModelInfoDataType = '';
  protected $foundationGenAiModelInfoType = GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfoFoundationGenAiModelInfo::class;
  protected $foundationGenAiModelInfoDataType = '';

  
  public function setCustomGenAiModelInfo(GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfoCustomGenAiModelInfo $customGenAiModelInfo)
  {
    $this->customGenAiModelInfo = $customGenAiModelInfo;
  }
  
  public function getCustomGenAiModelInfo()
  {
    return $this->customGenAiModelInfo;
  }
  
  public function setFoundationGenAiModelInfo(GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfoFoundationGenAiModelInfo $foundationGenAiModelInfo)
  {
    $this->foundationGenAiModelInfo = $foundationGenAiModelInfo;
  }
  
  public function getFoundationGenAiModelInfo()
  {
    return $this->foundationGenAiModelInfo;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfo::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfo');
