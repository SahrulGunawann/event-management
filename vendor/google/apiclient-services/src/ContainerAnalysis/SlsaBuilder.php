<?php


namespace Google\Service\ContainerAnalysis;

class SlsaBuilder extends \Google\Model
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


class_alias(SlsaBuilder::class, 'Google_Service_ContainerAnalysis_SlsaBuilder');
