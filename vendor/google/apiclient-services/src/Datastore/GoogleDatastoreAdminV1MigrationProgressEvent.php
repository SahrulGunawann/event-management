<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1MigrationProgressEvent extends \Google\Model
{
  
  public const STEP_MIGRATION_STEP_UNSPECIFIED = 'MIGRATION_STEP_UNSPECIFIED';
  
  public const STEP_PREPARE = 'PREPARE';
  
  public const STEP_START = 'START';
  
  public const STEP_APPLY_WRITES_SYNCHRONOUSLY = 'APPLY_WRITES_SYNCHRONOUSLY';
  
  public const STEP_COPY_AND_VERIFY = 'COPY_AND_VERIFY';
  
  public const STEP_REDIRECT_EVENTUALLY_CONSISTENT_READS = 'REDIRECT_EVENTUALLY_CONSISTENT_READS';
  
  public const STEP_REDIRECT_STRONGLY_CONSISTENT_READS = 'REDIRECT_STRONGLY_CONSISTENT_READS';
  
  public const STEP_REDIRECT_WRITES = 'REDIRECT_WRITES';
  protected $prepareStepDetailsType = GoogleDatastoreAdminV1PrepareStepDetails::class;
  protected $prepareStepDetailsDataType = '';
  protected $redirectWritesStepDetailsType = GoogleDatastoreAdminV1RedirectWritesStepDetails::class;
  protected $redirectWritesStepDetailsDataType = '';
  
  public $step;

  
  public function setPrepareStepDetails(GoogleDatastoreAdminV1PrepareStepDetails $prepareStepDetails)
  {
    $this->prepareStepDetails = $prepareStepDetails;
  }
  
  public function getPrepareStepDetails()
  {
    return $this->prepareStepDetails;
  }
  
  public function setRedirectWritesStepDetails(GoogleDatastoreAdminV1RedirectWritesStepDetails $redirectWritesStepDetails)
  {
    $this->redirectWritesStepDetails = $redirectWritesStepDetails;
  }
  
  public function getRedirectWritesStepDetails()
  {
    return $this->redirectWritesStepDetails;
  }
  
  public function setStep($step)
  {
    $this->step = $step;
  }
  
  public function getStep()
  {
    return $this->step;
  }
}


class_alias(GoogleDatastoreAdminV1MigrationProgressEvent::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1MigrationProgressEvent');
