<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedContentReportType extends \Google\Model
{
  
  public $systemViolation;

  
  public function setSystemViolation($systemViolation)
  {
    $this->systemViolation = $systemViolation;
  }
  
  public function getSystemViolation()
  {
    return $this->systemViolation;
  }
}


class_alias(AppsDynamiteSharedContentReportType::class, 'Google_Service_CloudSearch_AppsDynamiteSharedContentReportType');
