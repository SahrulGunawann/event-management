<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AssetResourceSpec extends \Google\Model
{
  
  public const READ_ACCESS_MODE_ACCESS_MODE_UNSPECIFIED = 'ACCESS_MODE_UNSPECIFIED';
  
  public const READ_ACCESS_MODE_DIRECT = 'DIRECT';
  
  public const READ_ACCESS_MODE_MANAGED = 'MANAGED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_STORAGE_BUCKET = 'STORAGE_BUCKET';
  
  public const TYPE_BIGQUERY_DATASET = 'BIGQUERY_DATASET';
  
  public $name;
  
  public $readAccessMode;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReadAccessMode($readAccessMode)
  {
    $this->readAccessMode = $readAccessMode;
  }
  
  public function getReadAccessMode()
  {
    return $this->readAccessMode;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDataplexV1AssetResourceSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AssetResourceSpec');
