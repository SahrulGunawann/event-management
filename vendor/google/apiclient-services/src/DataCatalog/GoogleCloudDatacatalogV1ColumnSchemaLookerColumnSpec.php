<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ColumnSchemaLookerColumnSpec extends \Google\Model
{
  
  public const TYPE_LOOKER_COLUMN_TYPE_UNSPECIFIED = 'LOOKER_COLUMN_TYPE_UNSPECIFIED';
  
  public const TYPE_DIMENSION = 'DIMENSION';
  
  public const TYPE_DIMENSION_GROUP = 'DIMENSION_GROUP';
  
  public const TYPE_FILTER = 'FILTER';
  
  public const TYPE_MEASURE = 'MEASURE';
  
  public const TYPE_PARAMETER = 'PARAMETER';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDatacatalogV1ColumnSchemaLookerColumnSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ColumnSchemaLookerColumnSpec');
