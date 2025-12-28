<?php


namespace Google\Service\RapidMigrationAssessment;

class GuestOsScan extends \Google\Model
{
  
  public $coreSource;

  
  public function setCoreSource($coreSource)
  {
    $this->coreSource = $coreSource;
  }
  
  public function getCoreSource()
  {
    return $this->coreSource;
  }
}


class_alias(GuestOsScan::class, 'Google_Service_RapidMigrationAssessment_GuestOsScan');
