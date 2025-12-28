<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportFeatureValuesOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'sourceUris';
  
  public $blockingOperationIds;
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';
  
  public $importedEntityCount;
  
  public $importedFeatureValueCount;
  
  public $invalidRowCount;
  
  public $sourceUris;
  
  public $timestampOutsideRetentionRowsCount;

  
  public function setBlockingOperationIds($blockingOperationIds)
  {
    $this->blockingOperationIds = $blockingOperationIds;
  }
  
  public function getBlockingOperationIds()
  {
    return $this->blockingOperationIds;
  }
  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
  
  public function setImportedEntityCount($importedEntityCount)
  {
    $this->importedEntityCount = $importedEntityCount;
  }
  
  public function getImportedEntityCount()
  {
    return $this->importedEntityCount;
  }
  
  public function setImportedFeatureValueCount($importedFeatureValueCount)
  {
    $this->importedFeatureValueCount = $importedFeatureValueCount;
  }
  
  public function getImportedFeatureValueCount()
  {
    return $this->importedFeatureValueCount;
  }
  
  public function setInvalidRowCount($invalidRowCount)
  {
    $this->invalidRowCount = $invalidRowCount;
  }
  
  public function getInvalidRowCount()
  {
    return $this->invalidRowCount;
  }
  
  public function setSourceUris($sourceUris)
  {
    $this->sourceUris = $sourceUris;
  }
  
  public function getSourceUris()
  {
    return $this->sourceUris;
  }
  
  public function setTimestampOutsideRetentionRowsCount($timestampOutsideRetentionRowsCount)
  {
    $this->timestampOutsideRetentionRowsCount = $timestampOutsideRetentionRowsCount;
  }
  
  public function getTimestampOutsideRetentionRowsCount()
  {
    return $this->timestampOutsideRetentionRowsCount;
  }
}


class_alias(GoogleCloudAiplatformV1ImportFeatureValuesOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportFeatureValuesOperationMetadata');
