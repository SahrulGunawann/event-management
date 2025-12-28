<?php


namespace Google\Service\Looker;

class RestoreInstanceRequest extends \Google\Model
{
  
  public $backup;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
}


class_alias(RestoreInstanceRequest::class, 'Google_Service_Looker_RestoreInstanceRequest');
