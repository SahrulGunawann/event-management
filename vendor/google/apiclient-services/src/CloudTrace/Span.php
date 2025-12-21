<?php


namespace Google\Service\CloudTrace;

class Span extends \Google\Model
{
  
  public const SPAN_KIND_SPAN_KIND_UNSPECIFIED = 'SPAN_KIND_UNSPECIFIED';
  
  public const SPAN_KIND_INTERNAL = 'INTERNAL';
  
  public const SPAN_KIND_SERVER = 'SERVER';
  
  public const SPAN_KIND_CLIENT = 'CLIENT';
  
  public const SPAN_KIND_PRODUCER = 'PRODUCER';
  
  public const SPAN_KIND_CONSUMER = 'CONSUMER';
  protected $attributesType = Attributes::class;
  protected $attributesDataType = '';
  
  public $childSpanCount;
  protected $displayNameType = TruncatableString::class;
  protected $displayNameDataType = '';
  
  public $endTime;
  protected $linksType = Links::class;
  protected $linksDataType = '';
  
  public $name;
  
  public $parentSpanId;
  
  public $sameProcessAsParentSpan;
  
  public $spanId;
  
  public $spanKind;
  protected $stackTraceType = StackTrace::class;
  protected $stackTraceDataType = '';
  
  public $startTime;
  protected $statusType = Status::class;
  protected $statusDataType = '';
  protected $timeEventsType = TimeEvents::class;
  protected $timeEventsDataType = '';

  
  public function setAttributes(Attributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setChildSpanCount($childSpanCount)
  {
    $this->childSpanCount = $childSpanCount;
  }
  
  public function getChildSpanCount()
  {
    return $this->childSpanCount;
  }
  
  public function setDisplayName(TruncatableString $displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLinks(Links $links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentSpanId($parentSpanId)
  {
    $this->parentSpanId = $parentSpanId;
  }
  
  public function getParentSpanId()
  {
    return $this->parentSpanId;
  }
  
  public function setSameProcessAsParentSpan($sameProcessAsParentSpan)
  {
    $this->sameProcessAsParentSpan = $sameProcessAsParentSpan;
  }
  
  public function getSameProcessAsParentSpan()
  {
    return $this->sameProcessAsParentSpan;
  }
  
  public function setSpanId($spanId)
  {
    $this->spanId = $spanId;
  }
  
  public function getSpanId()
  {
    return $this->spanId;
  }
  
  public function setSpanKind($spanKind)
  {
    $this->spanKind = $spanKind;
  }
  
  public function getSpanKind()
  {
    return $this->spanKind;
  }
  
  public function setStackTrace(StackTrace $stackTrace)
  {
    $this->stackTrace = $stackTrace;
  }
  
  public function getStackTrace()
  {
    return $this->stackTrace;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTimeEvents(TimeEvents $timeEvents)
  {
    $this->timeEvents = $timeEvents;
  }
  
  public function getTimeEvents()
  {
    return $this->timeEvents;
  }
}


class_alias(Span::class, 'Google_Service_CloudTrace_Span');
