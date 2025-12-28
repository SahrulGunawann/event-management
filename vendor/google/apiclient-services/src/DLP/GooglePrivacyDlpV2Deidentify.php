<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Deidentify extends \Google\Collection
{
  protected $collection_key = 'fileTypesToTransform';
  
  public $cloudStorageOutput;
  
  public $fileTypesToTransform;
  protected $transformationConfigType = GooglePrivacyDlpV2TransformationConfig::class;
  protected $transformationConfigDataType = '';
  protected $transformationDetailsStorageConfigType = GooglePrivacyDlpV2TransformationDetailsStorageConfig::class;
  protected $transformationDetailsStorageConfigDataType = '';

  
  public function setCloudStorageOutput($cloudStorageOutput)
  {
    $this->cloudStorageOutput = $cloudStorageOutput;
  }
  
  public function getCloudStorageOutput()
  {
    return $this->cloudStorageOutput;
  }
  
  public function setFileTypesToTransform($fileTypesToTransform)
  {
    $this->fileTypesToTransform = $fileTypesToTransform;
  }
  
  public function getFileTypesToTransform()
  {
    return $this->fileTypesToTransform;
  }
  
  public function setTransformationConfig(GooglePrivacyDlpV2TransformationConfig $transformationConfig)
  {
    $this->transformationConfig = $transformationConfig;
  }
  
  public function getTransformationConfig()
  {
    return $this->transformationConfig;
  }
  
  public function setTransformationDetailsStorageConfig(GooglePrivacyDlpV2TransformationDetailsStorageConfig $transformationDetailsStorageConfig)
  {
    $this->transformationDetailsStorageConfig = $transformationDetailsStorageConfig;
  }
  
  public function getTransformationDetailsStorageConfig()
  {
    return $this->transformationDetailsStorageConfig;
  }
}


class_alias(GooglePrivacyDlpV2Deidentify::class, 'Google_Service_DLP_GooglePrivacyDlpV2Deidentify');
