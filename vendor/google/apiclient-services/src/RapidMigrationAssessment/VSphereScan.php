<?php


namespace Google\Service\RapidMigrationAssessment;

class VSphereScan extends \Google\Model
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


class_alias(VSphereScan::class, 'Google_Service_RapidMigrationAssessment_VSphereScan');
