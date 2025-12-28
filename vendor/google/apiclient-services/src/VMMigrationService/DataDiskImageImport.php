<?php


namespace Google\Service\VMMigrationService;

class DataDiskImageImport extends \Google\Collection
{
  protected $collection_key = 'guestOsFeatures';
  
  public $guestOsFeatures;

  
  public function setGuestOsFeatures($guestOsFeatures)
  {
    $this->guestOsFeatures = $guestOsFeatures;
  }
  
  public function getGuestOsFeatures()
  {
    return $this->guestOsFeatures;
  }
}


class_alias(DataDiskImageImport::class, 'Google_Service_VMMigrationService_DataDiskImageImport');
