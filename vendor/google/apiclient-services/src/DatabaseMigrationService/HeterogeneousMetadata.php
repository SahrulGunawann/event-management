<?php


namespace Google\Service\DatabaseMigrationService;

class HeterogeneousMetadata extends \Google\Model
{
  
  public $unsupportedEventsCount;

  
  public function setUnsupportedEventsCount($unsupportedEventsCount)
  {
    $this->unsupportedEventsCount = $unsupportedEventsCount;
  }
  
  public function getUnsupportedEventsCount()
  {
    return $this->unsupportedEventsCount;
  }
}


class_alias(HeterogeneousMetadata::class, 'Google_Service_DatabaseMigrationService_HeterogeneousMetadata');
