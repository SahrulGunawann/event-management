<?php


namespace Google\Service\Spanner;

class DiagnosticMessage extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public const SEVERITY_FATAL = 'FATAL';
  protected $infoType = LocalizedString::class;
  protected $infoDataType = '';
  protected $metricType = LocalizedString::class;
  protected $metricDataType = '';
  
  public $metricSpecific;
  
  public $severity;
  protected $shortMessageType = LocalizedString::class;
  protected $shortMessageDataType = '';

  
  public function setInfo(LocalizedString $info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
  }
  
  public function setMetric(LocalizedString $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setMetricSpecific($metricSpecific)
  {
    $this->metricSpecific = $metricSpecific;
  }
  
  public function getMetricSpecific()
  {
    return $this->metricSpecific;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setShortMessage(LocalizedString $shortMessage)
  {
    $this->shortMessage = $shortMessage;
  }
  
  public function getShortMessage()
  {
    return $this->shortMessage;
  }
}


class_alias(DiagnosticMessage::class, 'Google_Service_Spanner_DiagnosticMessage');
