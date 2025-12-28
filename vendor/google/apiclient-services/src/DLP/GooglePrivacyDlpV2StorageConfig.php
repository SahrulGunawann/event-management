<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2StorageConfig extends \Google\Model
{
  protected $bigQueryOptionsType = GooglePrivacyDlpV2BigQueryOptions::class;
  protected $bigQueryOptionsDataType = '';
  protected $cloudStorageOptionsType = GooglePrivacyDlpV2CloudStorageOptions::class;
  protected $cloudStorageOptionsDataType = '';
  protected $datastoreOptionsType = GooglePrivacyDlpV2DatastoreOptions::class;
  protected $datastoreOptionsDataType = '';
  protected $hybridOptionsType = GooglePrivacyDlpV2HybridOptions::class;
  protected $hybridOptionsDataType = '';
  protected $timespanConfigType = GooglePrivacyDlpV2TimespanConfig::class;
  protected $timespanConfigDataType = '';

  
  public function setBigQueryOptions(GooglePrivacyDlpV2BigQueryOptions $bigQueryOptions)
  {
    $this->bigQueryOptions = $bigQueryOptions;
  }
  
  public function getBigQueryOptions()
  {
    return $this->bigQueryOptions;
  }
  
  public function setCloudStorageOptions(GooglePrivacyDlpV2CloudStorageOptions $cloudStorageOptions)
  {
    $this->cloudStorageOptions = $cloudStorageOptions;
  }
  
  public function getCloudStorageOptions()
  {
    return $this->cloudStorageOptions;
  }
  
  public function setDatastoreOptions(GooglePrivacyDlpV2DatastoreOptions $datastoreOptions)
  {
    $this->datastoreOptions = $datastoreOptions;
  }
  
  public function getDatastoreOptions()
  {
    return $this->datastoreOptions;
  }
  
  public function setHybridOptions(GooglePrivacyDlpV2HybridOptions $hybridOptions)
  {
    $this->hybridOptions = $hybridOptions;
  }
  
  public function getHybridOptions()
  {
    return $this->hybridOptions;
  }
  
  public function setTimespanConfig(GooglePrivacyDlpV2TimespanConfig $timespanConfig)
  {
    $this->timespanConfig = $timespanConfig;
  }
  
  public function getTimespanConfig()
  {
    return $this->timespanConfig;
  }
}


class_alias(GooglePrivacyDlpV2StorageConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2StorageConfig');
