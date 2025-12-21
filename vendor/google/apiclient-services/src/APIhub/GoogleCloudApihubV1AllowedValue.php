<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1AllowedValue extends \Google\Model
{
  
  public $description;
  
  public $displayName;
  
  public $id;
  
  public $immutable;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImmutable($immutable)
  {
    $this->immutable = $immutable;
  }
  
  public function getImmutable()
  {
    return $this->immutable;
  }
}


class_alias(GoogleCloudApihubV1AllowedValue::class, 'Google_Service_APIhub_GoogleCloudApihubV1AllowedValue');
