<?php


namespace Google\Service\AndroidManagement;

class ApplicationReportingSettings extends \Google\Model
{
  
  public $includeRemovedApps;

  
  public function setIncludeRemovedApps($includeRemovedApps)
  {
    $this->includeRemovedApps = $includeRemovedApps;
  }
  
  public function getIncludeRemovedApps()
  {
    return $this->includeRemovedApps;
  }
}


class_alias(ApplicationReportingSettings::class, 'Google_Service_AndroidManagement_ApplicationReportingSettings');
