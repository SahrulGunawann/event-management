<?php


namespace Google\Service\Datastream;

class OracleRdbms extends \Google\Collection
{
  protected $collection_key = 'oracleSchemas';
  protected $oracleSchemasType = OracleSchema::class;
  protected $oracleSchemasDataType = 'array';

  
  public function setOracleSchemas($oracleSchemas)
  {
    $this->oracleSchemas = $oracleSchemas;
  }
  
  public function getOracleSchemas()
  {
    return $this->oracleSchemas;
  }
}


class_alias(OracleRdbms::class, 'Google_Service_Datastream_OracleRdbms');
