<?php


namespace Google\Service\Bigquery;

class ExternalDataConfiguration extends \Google\Collection
{
  
  public const FILE_SET_SPEC_TYPE_FILE_SET_SPEC_TYPE_FILE_SYSTEM_MATCH = 'FILE_SET_SPEC_TYPE_FILE_SYSTEM_MATCH';
  
  public const FILE_SET_SPEC_TYPE_FILE_SET_SPEC_TYPE_NEW_LINE_DELIMITED_MANIFEST = 'FILE_SET_SPEC_TYPE_NEW_LINE_DELIMITED_MANIFEST';
  
  public const JSON_EXTENSION_JSON_EXTENSION_UNSPECIFIED = 'JSON_EXTENSION_UNSPECIFIED';
  
  public const JSON_EXTENSION_GEOJSON = 'GEOJSON';
  
  public const METADATA_CACHE_MODE_METADATA_CACHE_MODE_UNSPECIFIED = 'METADATA_CACHE_MODE_UNSPECIFIED';
  
  public const METADATA_CACHE_MODE_AUTOMATIC = 'AUTOMATIC';
  
  public const METADATA_CACHE_MODE_MANUAL = 'MANUAL';
  
  public const OBJECT_METADATA_OBJECT_METADATA_UNSPECIFIED = 'OBJECT_METADATA_UNSPECIFIED';
  
  public const OBJECT_METADATA_DIRECTORY = 'DIRECTORY';
  
  public const OBJECT_METADATA_SIMPLE = 'SIMPLE';
  protected $collection_key = 'timestampTargetPrecision';
  
  public $autodetect;
  protected $avroOptionsType = AvroOptions::class;
  protected $avroOptionsDataType = '';
  protected $bigtableOptionsType = BigtableOptions::class;
  protected $bigtableOptionsDataType = '';
  
  public $compression;
  
  public $connectionId;
  protected $csvOptionsType = CsvOptions::class;
  protected $csvOptionsDataType = '';
  
  public $dateFormat;
  
  public $datetimeFormat;
  
  public $decimalTargetTypes;
  
  public $fileSetSpecType;
  protected $googleSheetsOptionsType = GoogleSheetsOptions::class;
  protected $googleSheetsOptionsDataType = '';
  protected $hivePartitioningOptionsType = HivePartitioningOptions::class;
  protected $hivePartitioningOptionsDataType = '';
  
  public $ignoreUnknownValues;
  
  public $jsonExtension;
  protected $jsonOptionsType = JsonOptions::class;
  protected $jsonOptionsDataType = '';
  
  public $maxBadRecords;
  
  public $metadataCacheMode;
  
  public $objectMetadata;
  protected $parquetOptionsType = ParquetOptions::class;
  protected $parquetOptionsDataType = '';
  
  public $referenceFileSchemaUri;
  protected $schemaType = TableSchema::class;
  protected $schemaDataType = '';
  
  public $sourceFormat;
  
  public $sourceUris;
  
  public $timeFormat;
  
  public $timeZone;
  
  public $timestampFormat;
  
  public $timestampTargetPrecision;

  
  public function setAutodetect($autodetect)
  {
    $this->autodetect = $autodetect;
  }
  
  public function getAutodetect()
  {
    return $this->autodetect;
  }
  
  public function setAvroOptions(AvroOptions $avroOptions)
  {
    $this->avroOptions = $avroOptions;
  }
  
  public function getAvroOptions()
  {
    return $this->avroOptions;
  }
  
  public function setBigtableOptions(BigtableOptions $bigtableOptions)
  {
    $this->bigtableOptions = $bigtableOptions;
  }
  
  public function getBigtableOptions()
  {
    return $this->bigtableOptions;
  }
  
  public function setCompression($compression)
  {
    $this->compression = $compression;
  }
  
  public function getCompression()
  {
    return $this->compression;
  }
  
  public function setConnectionId($connectionId)
  {
    $this->connectionId = $connectionId;
  }
  
  public function getConnectionId()
  {
    return $this->connectionId;
  }
  
  public function setCsvOptions(CsvOptions $csvOptions)
  {
    $this->csvOptions = $csvOptions;
  }
  
  public function getCsvOptions()
  {
    return $this->csvOptions;
  }
  
  public function setDateFormat($dateFormat)
  {
    $this->dateFormat = $dateFormat;
  }
  
  public function getDateFormat()
  {
    return $this->dateFormat;
  }
  
  public function setDatetimeFormat($datetimeFormat)
  {
    $this->datetimeFormat = $datetimeFormat;
  }
  
  public function getDatetimeFormat()
  {
    return $this->datetimeFormat;
  }
  
  public function setDecimalTargetTypes($decimalTargetTypes)
  {
    $this->decimalTargetTypes = $decimalTargetTypes;
  }
  
  public function getDecimalTargetTypes()
  {
    return $this->decimalTargetTypes;
  }
  
  public function setFileSetSpecType($fileSetSpecType)
  {
    $this->fileSetSpecType = $fileSetSpecType;
  }
  
  public function getFileSetSpecType()
  {
    return $this->fileSetSpecType;
  }
  
  public function setGoogleSheetsOptions(GoogleSheetsOptions $googleSheetsOptions)
  {
    $this->googleSheetsOptions = $googleSheetsOptions;
  }
  
  public function getGoogleSheetsOptions()
  {
    return $this->googleSheetsOptions;
  }
  
  public function setHivePartitioningOptions(HivePartitioningOptions $hivePartitioningOptions)
  {
    $this->hivePartitioningOptions = $hivePartitioningOptions;
  }
  
  public function getHivePartitioningOptions()
  {
    return $this->hivePartitioningOptions;
  }
  
  public function setIgnoreUnknownValues($ignoreUnknownValues)
  {
    $this->ignoreUnknownValues = $ignoreUnknownValues;
  }
  
  public function getIgnoreUnknownValues()
  {
    return $this->ignoreUnknownValues;
  }
  
  public function setJsonExtension($jsonExtension)
  {
    $this->jsonExtension = $jsonExtension;
  }
  
  public function getJsonExtension()
  {
    return $this->jsonExtension;
  }
  
  public function setJsonOptions(JsonOptions $jsonOptions)
  {
    $this->jsonOptions = $jsonOptions;
  }
  
  public function getJsonOptions()
  {
    return $this->jsonOptions;
  }
  
  public function setMaxBadRecords($maxBadRecords)
  {
    $this->maxBadRecords = $maxBadRecords;
  }
  
  public function getMaxBadRecords()
  {
    return $this->maxBadRecords;
  }
  
  public function setMetadataCacheMode($metadataCacheMode)
  {
    $this->metadataCacheMode = $metadataCacheMode;
  }
  
  public function getMetadataCacheMode()
  {
    return $this->metadataCacheMode;
  }
  
  public function setObjectMetadata($objectMetadata)
  {
    $this->objectMetadata = $objectMetadata;
  }
  
  public function getObjectMetadata()
  {
    return $this->objectMetadata;
  }
  
  public function setParquetOptions(ParquetOptions $parquetOptions)
  {
    $this->parquetOptions = $parquetOptions;
  }
  
  public function getParquetOptions()
  {
    return $this->parquetOptions;
  }
  
  public function setReferenceFileSchemaUri($referenceFileSchemaUri)
  {
    $this->referenceFileSchemaUri = $referenceFileSchemaUri;
  }
  
  public function getReferenceFileSchemaUri()
  {
    return $this->referenceFileSchemaUri;
  }
  
  public function setSchema(TableSchema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setSourceFormat($sourceFormat)
  {
    $this->sourceFormat = $sourceFormat;
  }
  
  public function getSourceFormat()
  {
    return $this->sourceFormat;
  }
  
  public function setSourceUris($sourceUris)
  {
    $this->sourceUris = $sourceUris;
  }
  
  public function getSourceUris()
  {
    return $this->sourceUris;
  }
  
  public function setTimeFormat($timeFormat)
  {
    $this->timeFormat = $timeFormat;
  }
  
  public function getTimeFormat()
  {
    return $this->timeFormat;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setTimestampFormat($timestampFormat)
  {
    $this->timestampFormat = $timestampFormat;
  }
  
  public function getTimestampFormat()
  {
    return $this->timestampFormat;
  }
  
  public function setTimestampTargetPrecision($timestampTargetPrecision)
  {
    $this->timestampTargetPrecision = $timestampTargetPrecision;
  }
  
  public function getTimestampTargetPrecision()
  {
    return $this->timestampTargetPrecision;
  }
}


class_alias(ExternalDataConfiguration::class, 'Google_Service_Bigquery_ExternalDataConfiguration');
