<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2LargeCustomDictionaryConfig extends \Google\Model
{
  protected $bigQueryFieldType = GooglePrivacyDlpV2BigQueryField::class;
  protected $bigQueryFieldDataType = '';
  protected $cloudStorageFileSetType = GooglePrivacyDlpV2CloudStorageFileSet::class;
  protected $cloudStorageFileSetDataType = '';
  protected $outputPathType = GooglePrivacyDlpV2CloudStoragePath::class;
  protected $outputPathDataType = '';

  
  public function setBigQueryField(GooglePrivacyDlpV2BigQueryField $bigQueryField)
  {
    $this->bigQueryField = $bigQueryField;
  }
  
  public function getBigQueryField()
  {
    return $this->bigQueryField;
  }
  
  public function setCloudStorageFileSet(GooglePrivacyDlpV2CloudStorageFileSet $cloudStorageFileSet)
  {
    $this->cloudStorageFileSet = $cloudStorageFileSet;
  }
  
  public function getCloudStorageFileSet()
  {
    return $this->cloudStorageFileSet;
  }
  
  public function setOutputPath(GooglePrivacyDlpV2CloudStoragePath $outputPath)
  {
    $this->outputPath = $outputPath;
  }
  
  public function getOutputPath()
  {
    return $this->outputPath;
  }
}


class_alias(GooglePrivacyDlpV2LargeCustomDictionaryConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2LargeCustomDictionaryConfig');
