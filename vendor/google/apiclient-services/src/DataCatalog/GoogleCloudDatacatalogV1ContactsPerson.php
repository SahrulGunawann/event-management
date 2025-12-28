<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ContactsPerson extends \Google\Model
{
  
  public $designation;
  
  public $email;

  
  public function setDesignation($designation)
  {
    $this->designation = $designation;
  }
  
  public function getDesignation()
  {
    return $this->designation;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
}


class_alias(GoogleCloudDatacatalogV1ContactsPerson::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ContactsPerson');
