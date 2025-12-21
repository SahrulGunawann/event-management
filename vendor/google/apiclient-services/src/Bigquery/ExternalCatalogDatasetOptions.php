<?php


namespace Google\Service\Bigquery;

class ExternalCatalogDatasetOptions extends \Google\Model
{
  
  public $defaultStorageLocationUri;
  
  public $parameters;

  
  public function setDefaultStorageLocationUri($defaultStorageLocationUri)
  {
    $this->defaultStorageLocationUri = $defaultStorageLocationUri;
  }
  
  public function getDefaultStorageLocationUri()
  {
    return $this->defaultStorageLocationUri;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(ExternalCatalogDatasetOptions::class, 'Google_Service_Bigquery_ExternalCatalogDatasetOptions');
