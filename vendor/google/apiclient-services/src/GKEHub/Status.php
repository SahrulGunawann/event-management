<?php


namespace Google\Service\GKEHub;

class Status extends \Google\Model
{
  
  public $code;
  
  public $description;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(Status::class, 'Google_Service_GKEHub_Status');
