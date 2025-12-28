<?php


namespace Google\Service\Pubsub;

class CommitSchemaRequest extends \Google\Model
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


class_alias(CommitSchemaRequest::class, 'Google_Service_Pubsub_CommitSchemaRequest');
