<?php


namespace Google\Service\FirebaseDataConnect;

class Workaround extends \Google\Model
{
  
  public $description;
  
  public $reason;
  
  public $replace;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setReplace($replace)
  {
    $this->replace = $replace;
  }
  
  public function getReplace()
  {
    return $this->replace;
  }
}


class_alias(Workaround::class, 'Google_Service_FirebaseDataConnect_Workaround');
