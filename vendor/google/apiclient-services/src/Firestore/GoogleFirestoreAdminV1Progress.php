<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1Progress extends \Google\Model
{
  
  public $completedWork;
  
  public $estimatedWork;

  
  public function setCompletedWork($completedWork)
  {
    $this->completedWork = $completedWork;
  }
  
  public function getCompletedWork()
  {
    return $this->completedWork;
  }
  
  public function setEstimatedWork($estimatedWork)
  {
    $this->estimatedWork = $estimatedWork;
  }
  
  public function getEstimatedWork()
  {
    return $this->estimatedWork;
  }
}


class_alias(GoogleFirestoreAdminV1Progress::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1Progress');
