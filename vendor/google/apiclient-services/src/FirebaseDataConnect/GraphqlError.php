<?php


namespace Google\Service\FirebaseDataConnect;

class GraphqlError extends \Google\Collection
{
  protected $collection_key = 'path';
  protected $extensionsType = GraphqlErrorExtensions::class;
  protected $extensionsDataType = '';
  protected $locationsType = SourceLocation::class;
  protected $locationsDataType = 'array';
  
  public $message;
  
  public $path;

  
  public function setExtensions(GraphqlErrorExtensions $extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(GraphqlError::class, 'Google_Service_FirebaseDataConnect_GraphqlError');
