<?php


namespace Google\Service\Backupdr;

class BackupGcpResource extends \Google\Model
{
  
  public $gcpResourcename;
  
  public $location;
  
  public $type;

  
  public function setGcpResourcename($gcpResourcename)
  {
    $this->gcpResourcename = $gcpResourcename;
  }
  
  public function getGcpResourcename()
  {
    return $this->gcpResourcename;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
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


class_alias(BackupGcpResource::class, 'Google_Service_Backupdr_BackupGcpResource');
