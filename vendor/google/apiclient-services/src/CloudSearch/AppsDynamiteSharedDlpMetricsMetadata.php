<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedDlpMetricsMetadata extends \Google\Model
{
  
  public $dlpStatus;

  
  public function setDlpStatus($dlpStatus)
  {
    $this->dlpStatus = $dlpStatus;
  }
  
  public function getDlpStatus()
  {
    return $this->dlpStatus;
  }
}


class_alias(AppsDynamiteSharedDlpMetricsMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteSharedDlpMetricsMetadata');
