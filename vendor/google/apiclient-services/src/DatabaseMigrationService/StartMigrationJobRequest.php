<?php


namespace Google\Service\DatabaseMigrationService;

class StartMigrationJobRequest extends \Google\Model
{
  
  public $skipValidation;

  
  public function setSkipValidation($skipValidation)
  {
    $this->skipValidation = $skipValidation;
  }
  
  public function getSkipValidation()
  {
    return $this->skipValidation;
  }
}


class_alias(StartMigrationJobRequest::class, 'Google_Service_DatabaseMigrationService_StartMigrationJobRequest');
