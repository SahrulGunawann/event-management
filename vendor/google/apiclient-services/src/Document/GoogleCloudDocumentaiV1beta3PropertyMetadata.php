<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3PropertyMetadata extends \Google\Model
{
  protected $fieldExtractionMetadataType = GoogleCloudDocumentaiV1beta3FieldExtractionMetadata::class;
  protected $fieldExtractionMetadataDataType = '';
  
  public $inactive;

  
  public function setFieldExtractionMetadata(GoogleCloudDocumentaiV1beta3FieldExtractionMetadata $fieldExtractionMetadata)
  {
    $this->fieldExtractionMetadata = $fieldExtractionMetadata;
  }
  
  public function getFieldExtractionMetadata()
  {
    return $this->fieldExtractionMetadata;
  }
  
  public function setInactive($inactive)
  {
    $this->inactive = $inactive;
  }
  
  public function getInactive()
  {
    return $this->inactive;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3PropertyMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3PropertyMetadata');
