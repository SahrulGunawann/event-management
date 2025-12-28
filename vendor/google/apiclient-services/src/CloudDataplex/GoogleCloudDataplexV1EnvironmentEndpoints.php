<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EnvironmentEndpoints extends \Google\Model
{
  
  public $notebooks;
  
  public $sql;

  
  public function setNotebooks($notebooks)
  {
    $this->notebooks = $notebooks;
  }
  
  public function getNotebooks()
  {
    return $this->notebooks;
  }
  
  public function setSql($sql)
  {
    $this->sql = $sql;
  }
  
  public function getSql()
  {
    return $this->sql;
  }
}


class_alias(GoogleCloudDataplexV1EnvironmentEndpoints::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EnvironmentEndpoints');
