<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EntryLinkEntryReference extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_SOURCE = 'SOURCE';
  
  public const TYPE_TARGET = 'TARGET';
  
  public $name;
  
  public $path;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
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


class_alias(GoogleCloudDataplexV1EntryLinkEntryReference::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntryLinkEntryReference');
