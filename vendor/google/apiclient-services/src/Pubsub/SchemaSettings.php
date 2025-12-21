<?php


namespace Google\Service\Pubsub;

class SchemaSettings extends \Google\Model
{
  
  public const ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const ENCODING_JSON = 'JSON';
  
  public const ENCODING_BINARY = 'BINARY';
  
  public $encoding;
  
  public $firstRevisionId;
  
  public $lastRevisionId;
  
  public $schema;

  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setFirstRevisionId($firstRevisionId)
  {
    $this->firstRevisionId = $firstRevisionId;
  }
  
  public function getFirstRevisionId()
  {
    return $this->firstRevisionId;
  }
  
  public function setLastRevisionId($lastRevisionId)
  {
    $this->lastRevisionId = $lastRevisionId;
  }
  
  public function getLastRevisionId()
  {
    return $this->lastRevisionId;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(SchemaSettings::class, 'Google_Service_Pubsub_SchemaSettings');
