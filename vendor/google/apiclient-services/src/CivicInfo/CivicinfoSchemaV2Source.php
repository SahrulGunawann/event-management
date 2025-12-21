<?php


namespace Google\Service\CivicInfo;

class CivicinfoSchemaV2Source extends \Google\Model
{
  
  public $name;
  
  public $official;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOfficial($official)
  {
    $this->official = $official;
  }
  
  public function getOfficial()
  {
    return $this->official;
  }
}


class_alias(CivicinfoSchemaV2Source::class, 'Google_Service_CivicInfo_CivicinfoSchemaV2Source');
