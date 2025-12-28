<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1Process extends \Google\Model
{
  
  public $attributes;
  
  public $displayName;
  
  public $name;
  protected $originType = GoogleCloudDatacatalogLineageV1Origin::class;
  protected $originDataType = '';

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrigin(GoogleCloudDatacatalogLineageV1Origin $origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1Process::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1Process');
