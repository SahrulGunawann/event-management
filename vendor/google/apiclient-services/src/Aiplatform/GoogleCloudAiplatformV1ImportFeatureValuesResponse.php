<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportFeatureValuesResponse extends \Google\Model
{
  
  public $importedEntityCount;
  
  public $importedFeatureValueCount;
  
  public $invalidRowCount;
  
  public $timestampOutsideRetentionRowsCount;

  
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
  
  public function setTimestampOutsideRetentionRowsCount($timestampOutsideRetentionRowsCount)
  {
    $this->timestampOutsideRetentionRowsCount = $timestampOutsideRetentionRowsCount;
  }
  
  public function getTimestampOutsideRetentionRowsCount()
  {
    return $this->timestampOutsideRetentionRowsCount;
  }
}


class_alias(GoogleCloudAiplatformV1ImportFeatureValuesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportFeatureValuesResponse');
