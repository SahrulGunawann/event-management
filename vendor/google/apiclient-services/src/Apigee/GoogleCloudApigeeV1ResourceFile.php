<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ResourceFile extends \Google\Model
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


class_alias(GoogleCloudApigeeV1ResourceFile::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ResourceFile');
