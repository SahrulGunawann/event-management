<?php


namespace Google\Service\FirebaseDataConnect;

class Datasource extends \Google\Model
{
  protected $postgresqlType = PostgreSql::class;
  protected $postgresqlDataType = '';

  
  public function setPostgresql(PostgreSql $postgresql)
  {
    $this->postgresql = $postgresql;
  }
  
  public function getPostgresql()
  {
    return $this->postgresql;
  }
}


class_alias(Datasource::class, 'Google_Service_FirebaseDataConnect_Datasource');
