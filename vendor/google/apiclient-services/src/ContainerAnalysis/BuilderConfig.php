<?php


namespace Google\Service\ContainerAnalysis;

class BuilderConfig extends \Google\Model
{
  
  public $id;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(BuilderConfig::class, 'Google_Service_ContainerAnalysis_BuilderConfig');
