<?php


namespace Google\Service\CloudHealthcare;

class ParserConfig extends \Google\Model
{
  
  public const VERSION_PARSER_VERSION_UNSPECIFIED = 'PARSER_VERSION_UNSPECIFIED';
  
  public const VERSION_V1 = 'V1';
  
  public const VERSION_V2 = 'V2';
  
  public const VERSION_V3 = 'V3';
  
  public $allowNullHeader;
  protected $schemaType = SchemaPackage::class;
  protected $schemaDataType = '';
  
  public $segmentTerminator;
  
  public $version;

  
  public function setAllowNullHeader($allowNullHeader)
  {
    $this->allowNullHeader = $allowNullHeader;
  }
  
  public function getAllowNullHeader()
  {
    return $this->allowNullHeader;
  }
  
  public function setSchema(SchemaPackage $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setSegmentTerminator($segmentTerminator)
  {
    $this->segmentTerminator = $segmentTerminator;
  }
  
  public function getSegmentTerminator()
  {
    return $this->segmentTerminator;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ParserConfig::class, 'Google_Service_CloudHealthcare_ParserConfig');
