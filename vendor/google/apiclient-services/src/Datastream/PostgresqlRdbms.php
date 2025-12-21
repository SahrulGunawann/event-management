<?php


namespace Google\Service\Datastream;

class PostgresqlRdbms extends \Google\Collection
{
  protected $collection_key = 'postgresqlSchemas';
  protected $postgresqlSchemasType = PostgresqlSchema::class;
  protected $postgresqlSchemasDataType = 'array';

  
  public function setPostgresqlSchemas($postgresqlSchemas)
  {
    $this->postgresqlSchemas = $postgresqlSchemas;
  }
  
  public function getPostgresqlSchemas()
  {
    return $this->postgresqlSchemas;
  }
}


class_alias(PostgresqlRdbms::class, 'Google_Service_Datastream_PostgresqlRdbms');
