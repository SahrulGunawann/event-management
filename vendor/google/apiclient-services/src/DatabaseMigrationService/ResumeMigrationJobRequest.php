<?php


namespace Google\Service\DatabaseMigrationService;

class ResumeMigrationJobRequest extends \Google\Model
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


class_alias(ResumeMigrationJobRequest::class, 'Google_Service_DatabaseMigrationService_ResumeMigrationJobRequest');
