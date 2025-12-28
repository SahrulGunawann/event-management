<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2OutputStorageConfig extends \Google\Model
{
  
  public const OUTPUT_SCHEMA_OUTPUT_SCHEMA_UNSPECIFIED = 'OUTPUT_SCHEMA_UNSPECIFIED';
  
  public const OUTPUT_SCHEMA_BASIC_COLUMNS = 'BASIC_COLUMNS';
  
  public const OUTPUT_SCHEMA_GCS_COLUMNS = 'GCS_COLUMNS';
  
  public const OUTPUT_SCHEMA_DATASTORE_COLUMNS = 'DATASTORE_COLUMNS';
  
  public const OUTPUT_SCHEMA_BIG_QUERY_COLUMNS = 'BIG_QUERY_COLUMNS';
  
  public const OUTPUT_SCHEMA_ALL_COLUMNS = 'ALL_COLUMNS';
  
  public $outputSchema;
  protected $storagePathType = GooglePrivacyDlpV2CloudStoragePath::class;
  protected $storagePathDataType = '';
  protected $tableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $tableDataType = '';

  
  public function setOutputSchema($outputSchema)
  {
    $this->outputSchema = $outputSchema;
  }
  
  public function getOutputSchema()
  {
    return $this->outputSchema;
  }
  
  public function setStoragePath(GooglePrivacyDlpV2CloudStoragePath $storagePath)
  {
    $this->storagePath = $storagePath;
  }
  
  public function getStoragePath()
  {
    return $this->storagePath;
  }
  
  public function setTable(GooglePrivacyDlpV2BigQueryTable $table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
}


class_alias(GooglePrivacyDlpV2OutputStorageConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2OutputStorageConfig');
