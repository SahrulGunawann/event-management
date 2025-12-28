<?php


namespace Google\Service\CloudHealthcare;

class SchemaPackage extends \Google\Collection
{
  
  public const SCHEMATIZED_PARSING_TYPE_SCHEMATIZED_PARSING_TYPE_UNSPECIFIED = 'SCHEMATIZED_PARSING_TYPE_UNSPECIFIED';
  
  public const SCHEMATIZED_PARSING_TYPE_SOFT_FAIL = 'SOFT_FAIL';
  
  public const SCHEMATIZED_PARSING_TYPE_HARD_FAIL = 'HARD_FAIL';
  
  public const UNEXPECTED_SEGMENT_HANDLING_UNEXPECTED_SEGMENT_HANDLING_MODE_UNSPECIFIED = 'UNEXPECTED_SEGMENT_HANDLING_MODE_UNSPECIFIED';
  
  public const UNEXPECTED_SEGMENT_HANDLING_FAIL = 'FAIL';
  
  public const UNEXPECTED_SEGMENT_HANDLING_SKIP = 'SKIP';
  
  public const UNEXPECTED_SEGMENT_HANDLING_PARSE = 'PARSE';
  protected $collection_key = 'types';
  
  public $ignoreMinOccurs;
  protected $schemasType = Hl7SchemaConfig::class;
  protected $schemasDataType = 'array';
  
  public $schematizedParsingType;
  protected $typesType = Hl7TypesConfig::class;
  protected $typesDataType = 'array';
  
  public $unexpectedSegmentHandling;

  
  public function setIgnoreMinOccurs($ignoreMinOccurs)
  {
    $this->ignoreMinOccurs = $ignoreMinOccurs;
  }
  
  public function getIgnoreMinOccurs()
  {
    return $this->ignoreMinOccurs;
  }
  
  public function setSchemas($schemas)
  {
    $this->schemas = $schemas;
  }
  
  public function getSchemas()
  {
    return $this->schemas;
  }
  
  public function setSchematizedParsingType($schematizedParsingType)
  {
    $this->schematizedParsingType = $schematizedParsingType;
  }
  
  public function getSchematizedParsingType()
  {
    return $this->schematizedParsingType;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
  
  public function setUnexpectedSegmentHandling($unexpectedSegmentHandling)
  {
    $this->unexpectedSegmentHandling = $unexpectedSegmentHandling;
  }
  
  public function getUnexpectedSegmentHandling()
  {
    return $this->unexpectedSegmentHandling;
  }
}


class_alias(SchemaPackage::class, 'Google_Service_CloudHealthcare_SchemaPackage');
