<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ExportInsightsDataRequest extends \Google\Model
{
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_SCHEMA_VERSION_UNSPECIFIED = 'EXPORT_SCHEMA_VERSION_UNSPECIFIED';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V1 = 'EXPORT_V1';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V2 = 'EXPORT_V2';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V3 = 'EXPORT_V3';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V4 = 'EXPORT_V4';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V5 = 'EXPORT_V5';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V6 = 'EXPORT_V6';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V7 = 'EXPORT_V7';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V8 = 'EXPORT_V8';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V9 = 'EXPORT_V9';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V10 = 'EXPORT_V10';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V11 = 'EXPORT_V11';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V12 = 'EXPORT_V12';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V13 = 'EXPORT_V13';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_V14 = 'EXPORT_V14';
  
  public const EXPORT_SCHEMA_VERSION_EXPORT_VERSION_LATEST_AVAILABLE = 'EXPORT_VERSION_LATEST_AVAILABLE';
  
  public const WRITE_DISPOSITION_WRITE_DISPOSITION_UNSPECIFIED = 'WRITE_DISPOSITION_UNSPECIFIED';
  
  public const WRITE_DISPOSITION_WRITE_TRUNCATE = 'WRITE_TRUNCATE';
  
  public const WRITE_DISPOSITION_WRITE_APPEND = 'WRITE_APPEND';
  protected $bigQueryDestinationType = GoogleCloudContactcenterinsightsV1alpha1ExportInsightsDataRequestBigQueryDestination::class;
  protected $bigQueryDestinationDataType = '';
  
  public $exportSchemaVersion;
  
  public $filter;
  
  public $kmsKey;
  
  public $parent;
  
  public $writeDisposition;

  
  public function setBigQueryDestination(GoogleCloudContactcenterinsightsV1alpha1ExportInsightsDataRequestBigQueryDestination $bigQueryDestination)
  {
    $this->bigQueryDestination = $bigQueryDestination;
  }
  
  public function getBigQueryDestination()
  {
    return $this->bigQueryDestination;
  }
  
  public function setExportSchemaVersion($exportSchemaVersion)
  {
    $this->exportSchemaVersion = $exportSchemaVersion;
  }
  
  public function getExportSchemaVersion()
  {
    return $this->exportSchemaVersion;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setWriteDisposition($writeDisposition)
  {
    $this->writeDisposition = $writeDisposition;
  }
  
  public function getWriteDisposition()
  {
    return $this->writeDisposition;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1ExportInsightsDataRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ExportInsightsDataRequest');
