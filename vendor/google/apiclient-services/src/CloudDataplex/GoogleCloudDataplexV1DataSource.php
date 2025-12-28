<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataSource extends \Google\Model
{
  
  public $entity;
  
  public $resource;

  
  public function setEntity($entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudDataplexV1DataSource::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataSource');
