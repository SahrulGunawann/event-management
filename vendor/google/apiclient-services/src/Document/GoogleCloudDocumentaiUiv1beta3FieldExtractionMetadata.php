<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadata extends \Google\Model
{
  protected $entityQueryType = GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadataEntityQuery::class;
  protected $entityQueryDataType = '';
  protected $summaryOptionsType = GoogleCloudDocumentaiUiv1beta3SummaryOptions::class;
  protected $summaryOptionsDataType = '';

  
  public function setEntityQuery(GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadataEntityQuery $entityQuery)
  {
    $this->entityQuery = $entityQuery;
  }
  
  public function getEntityQuery()
  {
    return $this->entityQuery;
  }
  
  public function setSummaryOptions(GoogleCloudDocumentaiUiv1beta3SummaryOptions $summaryOptions)
  {
    $this->summaryOptions = $summaryOptions;
  }
  
  public function getSummaryOptions()
  {
    return $this->summaryOptions;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadata');
