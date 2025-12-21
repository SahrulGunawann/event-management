<?php


namespace Google\Service\ServiceManagement;

class Advice extends \Google\Model
{
  
  public $description;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(Advice::class, 'Google_Service_ServiceManagement_Advice');
