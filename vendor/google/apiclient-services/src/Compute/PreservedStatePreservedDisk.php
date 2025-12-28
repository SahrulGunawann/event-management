<?php


namespace Google\Service\Compute;

class PreservedStatePreservedDisk extends \Google\Model
{
  public const AUTO_DELETE_NEVER = 'NEVER';
  public const AUTO_DELETE_ON_PERMANENT_INSTANCE_DELETION = 'ON_PERMANENT_INSTANCE_DELETION';
  
  public const MODE_READ_ONLY = 'READ_ONLY';
  
  public const MODE_READ_WRITE = 'READ_WRITE';
  
  public $autoDelete;
  
  public $mode;
  
  public $source;

  
  public function setAutoDelete($autoDelete)
  {
    $this->autoDelete = $autoDelete;
  }
  
  public function getAutoDelete()
  {
    return $this->autoDelete;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(PreservedStatePreservedDisk::class, 'Google_Service_Compute_PreservedStatePreservedDisk');
