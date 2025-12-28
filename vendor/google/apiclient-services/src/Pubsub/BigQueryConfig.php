<?php


namespace Google\Service\Pubsub;

class BigQueryConfig extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const STATE_NOT_FOUND = 'NOT_FOUND';
  
  public const STATE_SCHEMA_MISMATCH = 'SCHEMA_MISMATCH';
  
  public const STATE_IN_TRANSIT_LOCATION_RESTRICTION = 'IN_TRANSIT_LOCATION_RESTRICTION';
  
  public $dropUnknownFields;
  
  public $serviceAccountEmail;
  
  public $state;
  
  public $table;
  
  public $useTableSchema;
  
  public $useTopicSchema;
  
  public $writeMetadata;

  
  public function setDropUnknownFields($dropUnknownFields)
  {
    $this->dropUnknownFields = $dropUnknownFields;
  }
  
  public function getDropUnknownFields()
  {
    return $this->dropUnknownFields;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setUseTableSchema($useTableSchema)
  {
    $this->useTableSchema = $useTableSchema;
  }
  
  public function getUseTableSchema()
  {
    return $this->useTableSchema;
  }
  
  public function setUseTopicSchema($useTopicSchema)
  {
    $this->useTopicSchema = $useTopicSchema;
  }
  
  public function getUseTopicSchema()
  {
    return $this->useTopicSchema;
  }
  
  public function setWriteMetadata($writeMetadata)
  {
    $this->writeMetadata = $writeMetadata;
  }
  
  public function getWriteMetadata()
  {
    return $this->writeMetadata;
  }
}


class_alias(BigQueryConfig::class, 'Google_Service_Pubsub_BigQueryConfig');
