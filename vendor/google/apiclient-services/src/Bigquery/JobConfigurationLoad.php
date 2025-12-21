<?php


namespace Google\Service\Bigquery;

class JobConfigurationLoad extends \Google\Collection
{
  
  public const COLUMN_NAME_CHARACTER_MAP_COLUMN_NAME_CHARACTER_MAP_UNSPECIFIED = 'COLUMN_NAME_CHARACTER_MAP_UNSPECIFIED';
  
  public const COLUMN_NAME_CHARACTER_MAP_STRICT = 'STRICT';
  
  public const COLUMN_NAME_CHARACTER_MAP_V1 = 'V1';
  
  public const COLUMN_NAME_CHARACTER_MAP_V2 = 'V2';
  
  public const FILE_SET_SPEC_TYPE_FILE_SET_SPEC_TYPE_FILE_SYSTEM_MATCH = 'FILE_SET_SPEC_TYPE_FILE_SYSTEM_MATCH';
  
  public const FILE_SET_SPEC_TYPE_FILE_SET_SPEC_TYPE_NEW_LINE_DELIMITED_MANIFEST = 'FILE_SET_SPEC_TYPE_NEW_LINE_DELIMITED_MANIFEST';
  
  public const JSON_EXTENSION_JSON_EXTENSION_UNSPECIFIED = 'JSON_EXTENSION_UNSPECIFIED';
  
  public const JSON_EXTENSION_GEOJSON = 'GEOJSON';
  
  public const SOURCE_COLUMN_MATCH_SOURCE_COLUMN_MATCH_UNSPECIFIED = 'SOURCE_COLUMN_MATCH_UNSPECIFIED';
  
  public const SOURCE_COLUMN_MATCH_POSITION = 'POSITION';
  
  public const SOURCE_COLUMN_MATCH_NAME = 'NAME';
  protected $collection_key = 'timestampTargetPrecision';
  
  public $allowJaggedRows;
  
  public $allowQuotedNewlines;
  
  public $autodetect;
  protected $clusteringType = Clustering::class;
  protected $clusteringDataType = '';
  
  public $columnNameCharacterMap;
  protected $connectionPropertiesType = ConnectionProperty::class;
  protected $connectionPropertiesDataType = 'array';
  
  public $copyFilesOnly;
  
  public $createDisposition;
  
  public $createSession;
  
  public $dateFormat;
  
  public $datetimeFormat;
  
  public $decimalTargetTypes;
  protected $destinationEncryptionConfigurationType = EncryptionConfiguration::class;
  protected $destinationEncryptionConfigurationDataType = '';
  protected $destinationTableType = TableReference::class;
  protected $destinationTableDataType = '';
  protected $destinationTablePropertiesType = DestinationTableProperties::class;
  protected $destinationTablePropertiesDataType = '';
  
  public $encoding;
  
  public $fieldDelimiter;
  
  public $fileSetSpecType;
  protected $hivePartitioningOptionsType = HivePartitioningOptions::class;
  protected $hivePartitioningOptionsDataType = '';
  
  public $ignoreUnknownValues;
  
  public $jsonExtension;
  
  public $maxBadRecords;
  
  public $nullMarker;
  
  public $nullMarkers;
  protected $parquetOptionsType = ParquetOptions::class;
  protected $parquetOptionsDataType = '';
  
  public $preserveAsciiControlCharacters;
  
  public $projectionFields;
  
  public $quote;
  protected $rangePartitioningType = RangePartitioning::class;
  protected $rangePartitioningDataType = '';
  
  public $referenceFileSchemaUri;
  protected $schemaType = TableSchema::class;
  protected $schemaDataType = '';
  
  public $schemaInline;
  
  public $schemaInlineFormat;
  
  public $schemaUpdateOptions;
  
  public $skipLeadingRows;
  
  public $sourceColumnMatch;
  
  public $sourceFormat;
  
  public $sourceUris;
  
  public $timeFormat;
  protected $timePartitioningType = TimePartitioning::class;
  protected $timePartitioningDataType = '';
  
  public $timeZone;
  
  public $timestampFormat;
  
  public $timestampTargetPrecision;
  
  public $useAvroLogicalTypes;
  
  public $writeDisposition;

  
  public function setAllowJaggedRows($allowJaggedRows)
  {
    $this->allowJaggedRows = $allowJaggedRows;
  }
  
  public function getAllowJaggedRows()
  {
    return $this->allowJaggedRows;
  }
  
  public function setAllowQuotedNewlines($allowQuotedNewlines)
  {
    $this->allowQuotedNewlines = $allowQuotedNewlines;
  }
  
  public function getAllowQuotedNewlines()
  {
    return $this->allowQuotedNewlines;
  }
  
  public function setAutodetect($autodetect)
  {
    $this->autodetect = $autodetect;
  }
  
  public function getAutodetect()
  {
    return $this->autodetect;
  }
  
  public function setClustering(Clustering $clustering)
  {
    $this->clustering = $clustering;
  }
  
  public function getClustering()
  {
    return $this->clustering;
  }
  
  public function setColumnNameCharacterMap($columnNameCharacterMap)
  {
    $this->columnNameCharacterMap = $columnNameCharacterMap;
  }
  
  public function getColumnNameCharacterMap()
  {
    return $this->columnNameCharacterMap;
  }
  
  public function setConnectionProperties($connectionProperties)
  {
    $this->connectionProperties = $connectionProperties;
  }
  
  public function getConnectionProperties()
  {
    return $this->connectionProperties;
  }
  
  public function setCopyFilesOnly($copyFilesOnly)
  {
    $this->copyFilesOnly = $copyFilesOnly;
  }
  
  public function getCopyFilesOnly()
  {
    return $this->copyFilesOnly;
  }
  
  public function setCreateDisposition($createDisposition)
  {
    $this->createDisposition = $createDisposition;
  }
  
  public function getCreateDisposition()
  {
    return $this->createDisposition;
  }
  
  public function setCreateSession($createSession)
  {
    $this->createSession = $createSession;
  }
  
  public function getCreateSession()
  {
    return $this->createSession;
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
  
  public function setDestinationEncryptionConfiguration(EncryptionConfiguration $destinationEncryptionConfiguration)
  {
    $this->destinationEncryptionConfiguration = $destinationEncryptionConfiguration;
  }
  
  public function getDestinationEncryptionConfiguration()
  {
    return $this->destinationEncryptionConfiguration;
  }
  
  public function setDestinationTable(TableReference $destinationTable)
  {
    $this->destinationTable = $destinationTable;
  }
  
  public function getDestinationTable()
  {
    return $this->destinationTable;
  }
  
  public function setDestinationTableProperties(DestinationTableProperties $destinationTableProperties)
  {
    $this->destinationTableProperties = $destinationTableProperties;
  }
  
  public function getDestinationTableProperties()
  {
    return $this->destinationTableProperties;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setFieldDelimiter($fieldDelimiter)
  {
    $this->fieldDelimiter = $fieldDelimiter;
  }
  
  public function getFieldDelimiter()
  {
    return $this->fieldDelimiter;
  }
  
  public function setFileSetSpecType($fileSetSpecType)
  {
    $this->fileSetSpecType = $fileSetSpecType;
  }
  
  public function getFileSetSpecType()
  {
    return $this->fileSetSpecType;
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
  
  public function setMaxBadRecords($maxBadRecords)
  {
    $this->maxBadRecords = $maxBadRecords;
  }
  
  public function getMaxBadRecords()
  {
    return $this->maxBadRecords;
  }
  
  public function setNullMarker($nullMarker)
  {
    $this->nullMarker = $nullMarker;
  }
  
  public function getNullMarker()
  {
    return $this->nullMarker;
  }
  
  public function setNullMarkers($nullMarkers)
  {
    $this->nullMarkers = $nullMarkers;
  }
  
  public function getNullMarkers()
  {
    return $this->nullMarkers;
  }
  
  public function setParquetOptions(ParquetOptions $parquetOptions)
  {
    $this->parquetOptions = $parquetOptions;
  }
  
  public function getParquetOptions()
  {
    return $this->parquetOptions;
  }
  
  public function setPreserveAsciiControlCharacters($preserveAsciiControlCharacters)
  {
    $this->preserveAsciiControlCharacters = $preserveAsciiControlCharacters;
  }
  
  public function getPreserveAsciiControlCharacters()
  {
    return $this->preserveAsciiControlCharacters;
  }
  
  public function setProjectionFields($projectionFields)
  {
    $this->projectionFields = $projectionFields;
  }
  
  public function getProjectionFields()
  {
    return $this->projectionFields;
  }
  
  public function setQuote($quote)
  {
    $this->quote = $quote;
  }
  
  public function getQuote()
  {
    return $this->quote;
  }
  
  public function setRangePartitioning(RangePartitioning $rangePartitioning)
  {
    $this->rangePartitioning = $rangePartitioning;
  }
  
  public function getRangePartitioning()
  {
    return $this->rangePartitioning;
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
  
  public function setSchemaInline($schemaInline)
  {
    $this->schemaInline = $schemaInline;
  }
  
  public function getSchemaInline()
  {
    return $this->schemaInline;
  }
  
  public function setSchemaInlineFormat($schemaInlineFormat)
  {
    $this->schemaInlineFormat = $schemaInlineFormat;
  }
  
  public function getSchemaInlineFormat()
  {
    return $this->schemaInlineFormat;
  }
  
  public function setSchemaUpdateOptions($schemaUpdateOptions)
  {
    $this->schemaUpdateOptions = $schemaUpdateOptions;
  }
  
  public function getSchemaUpdateOptions()
  {
    return $this->schemaUpdateOptions;
  }
  
  public function setSkipLeadingRows($skipLeadingRows)
  {
    $this->skipLeadingRows = $skipLeadingRows;
  }
  
  public function getSkipLeadingRows()
  {
    return $this->skipLeadingRows;
  }
  
  public function setSourceColumnMatch($sourceColumnMatch)
  {
    $this->sourceColumnMatch = $sourceColumnMatch;
  }
  
  public function getSourceColumnMatch()
  {
    return $this->sourceColumnMatch;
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
  
  public function setTimePartitioning(TimePartitioning $timePartitioning)
  {
    $this->timePartitioning = $timePartitioning;
  }
  
  public function getTimePartitioning()
  {
    return $this->timePartitioning;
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
  
  public function setUseAvroLogicalTypes($useAvroLogicalTypes)
  {
    $this->useAvroLogicalTypes = $useAvroLogicalTypes;
  }
  
  public function getUseAvroLogicalTypes()
  {
    return $this->useAvroLogicalTypes;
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


class_alias(JobConfigurationLoad::class, 'Google_Service_Bigquery_JobConfigurationLoad');
