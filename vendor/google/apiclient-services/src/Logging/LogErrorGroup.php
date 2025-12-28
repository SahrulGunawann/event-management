<?php


namespace Google\Service\Logging;

class LogErrorGroup extends \Google\Model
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


class_alias(LogErrorGroup::class, 'Google_Service_Logging_LogErrorGroup');
