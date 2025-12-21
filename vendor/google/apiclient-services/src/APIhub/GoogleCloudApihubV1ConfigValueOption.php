<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ConfigValueOption extends \Google\Model
{
  
  public $description;
  
  public $displayName;
  
  public $id;

  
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
}


class_alias(GoogleCloudApihubV1ConfigValueOption::class, 'Google_Service_APIhub_GoogleCloudApihubV1ConfigValueOption');
