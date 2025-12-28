<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3PropertyMetadata extends \Google\Model
{
  protected $fieldExtractionMetadataType = GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadata::class;
  protected $fieldExtractionMetadataDataType = '';
  protected $fieldTierMetadataType = GoogleCloudDocumentaiUiv1beta3FieldTierMetadata::class;
  protected $fieldTierMetadataDataType = '';
  protected $humanReviewLabelingMetadataType = GoogleCloudDocumentaiUiv1beta3HumanReviewLabelingMetadata::class;
  protected $humanReviewLabelingMetadataDataType = '';
  protected $humanReviewMetadataType = GoogleCloudDocumentaiUiv1beta3HumanReviewValidationMetadata::class;
  protected $humanReviewMetadataDataType = '';
  
  public $inactive;
  protected $schemaEditabilityMetadataType = GoogleCloudDocumentaiUiv1beta3SchemaEditabilityMetadata::class;
  protected $schemaEditabilityMetadataDataType = '';
  protected $schemaInferenceMetadataType = GoogleCloudDocumentaiUiv1beta3SchemaInferenceMetadata::class;
  protected $schemaInferenceMetadataDataType = '';

  
  public function setFieldExtractionMetadata(GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadata $fieldExtractionMetadata)
  {
    $this->fieldExtractionMetadata = $fieldExtractionMetadata;
  }
  
  public function getFieldExtractionMetadata()
  {
    return $this->fieldExtractionMetadata;
  }
  
  public function setFieldTierMetadata(GoogleCloudDocumentaiUiv1beta3FieldTierMetadata $fieldTierMetadata)
  {
    $this->fieldTierMetadata = $fieldTierMetadata;
  }
  
  public function getFieldTierMetadata()
  {
    return $this->fieldTierMetadata;
  }
  
  public function setHumanReviewLabelingMetadata(GoogleCloudDocumentaiUiv1beta3HumanReviewLabelingMetadata $humanReviewLabelingMetadata)
  {
    $this->humanReviewLabelingMetadata = $humanReviewLabelingMetadata;
  }
  
  public function getHumanReviewLabelingMetadata()
  {
    return $this->humanReviewLabelingMetadata;
  }
  
  public function setHumanReviewMetadata(GoogleCloudDocumentaiUiv1beta3HumanReviewValidationMetadata $humanReviewMetadata)
  {
    $this->humanReviewMetadata = $humanReviewMetadata;
  }
  
  public function getHumanReviewMetadata()
  {
    return $this->humanReviewMetadata;
  }
  
  public function setInactive($inactive)
  {
    $this->inactive = $inactive;
  }
  
  public function getInactive()
  {
    return $this->inactive;
  }
  
  public function setSchemaEditabilityMetadata(GoogleCloudDocumentaiUiv1beta3SchemaEditabilityMetadata $schemaEditabilityMetadata)
  {
    $this->schemaEditabilityMetadata = $schemaEditabilityMetadata;
  }
  
  public function getSchemaEditabilityMetadata()
  {
    return $this->schemaEditabilityMetadata;
  }
  
  public function setSchemaInferenceMetadata(GoogleCloudDocumentaiUiv1beta3SchemaInferenceMetadata $schemaInferenceMetadata)
  {
    $this->schemaInferenceMetadata = $schemaInferenceMetadata;
  }
  
  public function getSchemaInferenceMetadata()
  {
    return $this->schemaInferenceMetadata;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3PropertyMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3PropertyMetadata');
