<?php


namespace Google\Service\ServiceControl;

class V2LogEntry extends \Google\Model
{
  
  public const SEVERITY_DEFAULT = 'DEFAULT';
  
  public const SEVERITY_DEBUG = 'DEBUG';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const SEVERITY_NOTICE = 'NOTICE';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public const SEVERITY_ALERT = 'ALERT';
  
  public const SEVERITY_EMERGENCY = 'EMERGENCY';
  protected $httpRequestType = V2HttpRequest::class;
  protected $httpRequestDataType = '';
  
  public $insertId;
  
  public $labels;
  
  public $monitoredResourceLabels;
  
  public $name;
  protected $operationType = V2LogEntryOperation::class;
  protected $operationDataType = '';
  
  public $protoPayload;
  
  public $severity;
  protected $sourceLocationType = V2LogEntrySourceLocation::class;
  protected $sourceLocationDataType = '';
  
  public $structPayload;
  
  public $textPayload;
  
  public $timestamp;
  
  public $trace;

  
  public function setHttpRequest(V2HttpRequest $httpRequest)
  {
    $this->httpRequest = $httpRequest;
  }
  
  public function getHttpRequest()
  {
    return $this->httpRequest;
  }
  
  public function setInsertId($insertId)
  {
    $this->insertId = $insertId;
  }
  
  public function getInsertId()
  {
    return $this->insertId;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMonitoredResourceLabels($monitoredResourceLabels)
  {
    $this->monitoredResourceLabels = $monitoredResourceLabels;
  }
  
  public function getMonitoredResourceLabels()
  {
    return $this->monitoredResourceLabels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperation(V2LogEntryOperation $operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setProtoPayload($protoPayload)
  {
    $this->protoPayload = $protoPayload;
  }
  
  public function getProtoPayload()
  {
    return $this->protoPayload;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setSourceLocation(V2LogEntrySourceLocation $sourceLocation)
  {
    $this->sourceLocation = $sourceLocation;
  }
  
  public function getSourceLocation()
  {
    return $this->sourceLocation;
  }
  
  public function setStructPayload($structPayload)
  {
    $this->structPayload = $structPayload;
  }
  
  public function getStructPayload()
  {
    return $this->structPayload;
  }
  
  public function setTextPayload($textPayload)
  {
    $this->textPayload = $textPayload;
  }
  
  public function getTextPayload()
  {
    return $this->textPayload;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setTrace($trace)
  {
    $this->trace = $trace;
  }
  
  public function getTrace()
  {
    return $this->trace;
  }
}


class_alias(V2LogEntry::class, 'Google_Service_ServiceControl_V2LogEntry');
