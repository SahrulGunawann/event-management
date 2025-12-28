<?php


namespace Google\Service\Logging;

class LogEntry extends \Google\Collection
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
  protected $collection_key = 'errorGroups';
  protected $apphubType = AppHub::class;
  protected $apphubDataType = '';
  protected $apphubDestinationType = AppHub::class;
  protected $apphubDestinationDataType = '';
  protected $errorGroupsType = LogErrorGroup::class;
  protected $errorGroupsDataType = 'array';
  protected $httpRequestType = HttpRequest::class;
  protected $httpRequestDataType = '';
  
  public $insertId;
  
  public $jsonPayload;
  
  public $labels;
  
  public $logName;
  protected $metadataType = MonitoredResourceMetadata::class;
  protected $metadataDataType = '';
  protected $operationType = LogEntryOperation::class;
  protected $operationDataType = '';
  
  public $protoPayload;
  
  public $receiveTimestamp;
  protected $resourceType = MonitoredResource::class;
  protected $resourceDataType = '';
  
  public $severity;
  protected $sourceLocationType = LogEntrySourceLocation::class;
  protected $sourceLocationDataType = '';
  
  public $spanId;
  protected $splitType = LogSplit::class;
  protected $splitDataType = '';
  
  public $textPayload;
  
  public $timestamp;
  
  public $trace;
  
  public $traceSampled;

  
  public function setApphub(AppHub $apphub)
  {
    $this->apphub = $apphub;
  }
  
  public function getApphub()
  {
    return $this->apphub;
  }
  
  public function setApphubDestination(AppHub $apphubDestination)
  {
    $this->apphubDestination = $apphubDestination;
  }
  
  public function getApphubDestination()
  {
    return $this->apphubDestination;
  }
  
  public function setErrorGroups($errorGroups)
  {
    $this->errorGroups = $errorGroups;
  }
  
  public function getErrorGroups()
  {
    return $this->errorGroups;
  }
  
  public function setHttpRequest(HttpRequest $httpRequest)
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
  
  public function setJsonPayload($jsonPayload)
  {
    $this->jsonPayload = $jsonPayload;
  }
  
  public function getJsonPayload()
  {
    return $this->jsonPayload;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLogName($logName)
  {
    $this->logName = $logName;
  }
  
  public function getLogName()
  {
    return $this->logName;
  }
  
  public function setMetadata(MonitoredResourceMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setOperation(LogEntryOperation $operation)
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
  
  public function setReceiveTimestamp($receiveTimestamp)
  {
    $this->receiveTimestamp = $receiveTimestamp;
  }
  
  public function getReceiveTimestamp()
  {
    return $this->receiveTimestamp;
  }
  
  public function setResource(MonitoredResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setSourceLocation(LogEntrySourceLocation $sourceLocation)
  {
    $this->sourceLocation = $sourceLocation;
  }
  
  public function getSourceLocation()
  {
    return $this->sourceLocation;
  }
  
  public function setSpanId($spanId)
  {
    $this->spanId = $spanId;
  }
  
  public function getSpanId()
  {
    return $this->spanId;
  }
  
  public function setSplit(LogSplit $split)
  {
    $this->split = $split;
  }
  
  public function getSplit()
  {
    return $this->split;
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
  
  public function setTraceSampled($traceSampled)
  {
    $this->traceSampled = $traceSampled;
  }
  
  public function getTraceSampled()
  {
    return $this->traceSampled;
  }
}


class_alias(LogEntry::class, 'Google_Service_Logging_LogEntry');
