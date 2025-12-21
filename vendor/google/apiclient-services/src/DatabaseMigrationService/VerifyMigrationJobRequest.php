<?php


namespace Google\Service\DatabaseMigrationService;

class VerifyMigrationJobRequest extends \Google\Model
{
  protected $migrationJobType = MigrationJob::class;
  protected $migrationJobDataType = '';
  
  public $updateMask;

  
  public function setMigrationJob(MigrationJob $migrationJob)
  {
    $this->migrationJob = $migrationJob;
  }
  
  public function getMigrationJob()
  {
    return $this->migrationJob;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(VerifyMigrationJobRequest::class, 'Google_Service_DatabaseMigrationService_VerifyMigrationJobRequest');
