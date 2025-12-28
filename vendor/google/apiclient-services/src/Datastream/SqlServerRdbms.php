<?php


namespace Google\Service\Datastream;

class SqlServerRdbms extends \Google\Collection
{
  protected $collection_key = 'schemas';
  protected $schemasType = SqlServerSchema::class;
  protected $schemasDataType = 'array';

  
  public function setSchemas($schemas)
  {
    $this->schemas = $schemas;
  }
  
  public function getSchemas()
  {
    return $this->schemas;
  }
}


class_alias(SqlServerRdbms::class, 'Google_Service_Datastream_SqlServerRdbms');
