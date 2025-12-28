<?php


namespace Google\Service\CivicInfo;

class CivicinfoSchemaV2Channel extends \Google\Model
{
  
  public $id;
  
  public $type;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(CivicinfoSchemaV2Channel::class, 'Google_Service_CivicInfo_CivicinfoSchemaV2Channel');
