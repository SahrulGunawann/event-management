<?php


namespace Google\Service\Bigquery;

class UndeleteDatasetRequest extends \Google\Model
{
  
  public $deletionTime;

  
  public function setDeletionTime($deletionTime)
  {
    $this->deletionTime = $deletionTime;
  }
  
  public function getDeletionTime()
  {
    return $this->deletionTime;
  }
}


class_alias(UndeleteDatasetRequest::class, 'Google_Service_Bigquery_UndeleteDatasetRequest');
