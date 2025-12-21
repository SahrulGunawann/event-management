<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1beta1Progress extends \Google\Model
{
  
  public $workCompleted;
  
  public $workEstimated;

  
  public function setWorkCompleted($workCompleted)
  {
    $this->workCompleted = $workCompleted;
  }
  
  public function getWorkCompleted()
  {
    return $this->workCompleted;
  }
  
  public function setWorkEstimated($workEstimated)
  {
    $this->workEstimated = $workEstimated;
  }
  
  public function getWorkEstimated()
  {
    return $this->workEstimated;
  }
}


class_alias(GoogleDatastoreAdminV1beta1Progress::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1beta1Progress');
