<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2betaUserEventImportSummary extends \Google\Model
{
  
  public $joinedEventsCount;
  
  public $unjoinedEventsCount;

  
  public function setJoinedEventsCount($joinedEventsCount)
  {
    $this->joinedEventsCount = $joinedEventsCount;
  }
  
  public function getJoinedEventsCount()
  {
    return $this->joinedEventsCount;
  }
  
  public function setUnjoinedEventsCount($unjoinedEventsCount)
  {
    $this->unjoinedEventsCount = $unjoinedEventsCount;
  }
  
  public function getUnjoinedEventsCount()
  {
    return $this->unjoinedEventsCount;
  }
}


class_alias(GoogleCloudRetailV2betaUserEventImportSummary::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2betaUserEventImportSummary');
