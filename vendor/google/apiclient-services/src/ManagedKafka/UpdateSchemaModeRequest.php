<?php


namespace Google\Service\ManagedKafka;

class UpdateSchemaModeRequest extends \Google\Model
{
  
  public const MODE_NONE = 'NONE';
  
  public const MODE_READONLY = 'READONLY';
  
  public const MODE_READWRITE = 'READWRITE';
  
  public const MODE_IMPORT = 'IMPORT';
  
  public $mode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(UpdateSchemaModeRequest::class, 'Google_Service_ManagedKafka_UpdateSchemaModeRequest');
