<?php


namespace Google\Service\Pubsub;

class ValidateSchemaRequest extends \Google\Model
{
  protected $schemaType = Schema::class;
  protected $schemaDataType = '';

  
  public function setSchema(Schema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
}


class_alias(ValidateSchemaRequest::class, 'Google_Service_Pubsub_ValidateSchemaRequest');
