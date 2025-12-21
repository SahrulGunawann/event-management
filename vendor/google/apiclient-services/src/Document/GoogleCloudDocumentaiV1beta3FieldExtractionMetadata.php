<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3FieldExtractionMetadata extends \Google\Model
{
  protected $summaryOptionsType = GoogleCloudDocumentaiV1beta3SummaryOptions::class;
  protected $summaryOptionsDataType = '';

  
  public function setSummaryOptions(GoogleCloudDocumentaiV1beta3SummaryOptions $summaryOptions)
  {
    $this->summaryOptions = $summaryOptions;
  }
  
  public function getSummaryOptions()
  {
    return $this->summaryOptions;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3FieldExtractionMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3FieldExtractionMetadata');
