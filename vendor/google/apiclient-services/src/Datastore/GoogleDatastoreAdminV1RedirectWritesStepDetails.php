<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1RedirectWritesStepDetails extends \Google\Model
{
  
  public const CONCURRENCY_MODE_CONCURRENCY_MODE_UNSPECIFIED = 'CONCURRENCY_MODE_UNSPECIFIED';
  
  public const CONCURRENCY_MODE_PESSIMISTIC = 'PESSIMISTIC';
  
  public const CONCURRENCY_MODE_OPTIMISTIC = 'OPTIMISTIC';
  
  public const CONCURRENCY_MODE_OPTIMISTIC_WITH_ENTITY_GROUPS = 'OPTIMISTIC_WITH_ENTITY_GROUPS';
  
  public $concurrencyMode;

  
  public function setConcurrencyMode($concurrencyMode)
  {
    $this->concurrencyMode = $concurrencyMode;
  }
  
  public function getConcurrencyMode()
  {
    return $this->concurrencyMode;
  }
}


class_alias(GoogleDatastoreAdminV1RedirectWritesStepDetails::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1RedirectWritesStepDetails');
