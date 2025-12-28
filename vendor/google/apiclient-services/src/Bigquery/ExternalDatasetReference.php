<?php


namespace Google\Service\Bigquery;

class ExternalDatasetReference extends \Google\Model
{
  
  public $connection;
  
  public $externalSource;

  
  public function setConnection($connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
  
  public function setExternalSource($externalSource)
  {
    $this->externalSource = $externalSource;
  }
  
  public function getExternalSource()
  {
    return $this->externalSource;
  }
}


class_alias(ExternalDatasetReference::class, 'Google_Service_Bigquery_ExternalDatasetReference');
