<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EntrySourceAncestor extends \Google\Model
{
  
  public $name;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleCloudDataplexV1EntrySourceAncestor::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntrySourceAncestor');
