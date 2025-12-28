<?php


namespace Google\Service\Monitoring;

class LogMetadata extends \Google\Model
{
  
  public $extractedLabels;

  
  public function setExtractedLabels($extractedLabels)
  {
    $this->extractedLabels = $extractedLabels;
  }
  
  public function getExtractedLabels()
  {
    return $this->extractedLabels;
  }
}


class_alias(LogMetadata::class, 'Google_Service_Monitoring_LogMetadata');
