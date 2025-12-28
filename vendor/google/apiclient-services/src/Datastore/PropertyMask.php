<?php


namespace Google\Service\Datastore;

class PropertyMask extends \Google\Collection
{
  protected $collection_key = 'paths';
  
  public $paths;

  
  public function setPaths($paths)
  {
    $this->paths = $paths;
  }
  
  public function getPaths()
  {
    return $this->paths;
  }
}


class_alias(PropertyMask::class, 'Google_Service_Datastore_PropertyMask');
