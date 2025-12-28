<?php


namespace Google\Service\Pubsub;

class ValidateMessageRequest extends \Google\Model
{
  
  public const ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const ENCODING_JSON = 'JSON';
  
  public const ENCODING_BINARY = 'BINARY';
  
  public $encoding;
  
  public $message;
  
  public $name;
  protected $schemaType = Schema::class;
  protected $schemaDataType = '';

  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchema(Schema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(ValidateMessageRequest::class, 'Google_Service_Pubsub_ValidateMessageRequest');
