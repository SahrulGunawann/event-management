<?php


namespace Google\Service\Datastream;

class JsonFileFormat extends \Google\Model
{
  
  public const COMPRESSION_JSON_COMPRESSION_UNSPECIFIED = 'JSON_COMPRESSION_UNSPECIFIED';
  
  public const COMPRESSION_NO_COMPRESSION = 'NO_COMPRESSION';
  
  public const COMPRESSION_GZIP = 'GZIP';
  
  public const SCHEMA_FILE_FORMAT_SCHEMA_FILE_FORMAT_UNSPECIFIED = 'SCHEMA_FILE_FORMAT_UNSPECIFIED';
  
  public const SCHEMA_FILE_FORMAT_NO_SCHEMA_FILE = 'NO_SCHEMA_FILE';
  
  public const SCHEMA_FILE_FORMAT_AVRO_SCHEMA_FILE = 'AVRO_SCHEMA_FILE';
  
  public $compression;
  
  public $schemaFileFormat;

  
  public function setCompression($compression)
  {
    $this->compression = $compression;
  }
  
  public function getCompression()
  {
    return $this->compression;
  }
  
  public function setSchemaFileFormat($schemaFileFormat)
  {
    $this->schemaFileFormat = $schemaFileFormat;
  }
  
  public function getSchemaFileFormat()
  {
    return $this->schemaFileFormat;
  }
}


class_alias(JsonFileFormat::class, 'Google_Service_Datastream_JsonFileFormat');
