<?php


namespace Google\Service\CloudTrace;

class TimeEvent extends \Google\Model
{
  protected $annotationType = Annotation::class;
  protected $annotationDataType = '';
  protected $messageEventType = MessageEvent::class;
  protected $messageEventDataType = '';
  
  public $time;

  
  public function setAnnotation(Annotation $annotation)
  {
    $this->annotation = $annotation;
  }
  
  public function getAnnotation()
  {
    return $this->annotation;
  }
  
  public function setMessageEvent(MessageEvent $messageEvent)
  {
    $this->messageEvent = $messageEvent;
  }
  
  public function getMessageEvent()
  {
    return $this->messageEvent;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(TimeEvent::class, 'Google_Service_CloudTrace_TimeEvent');
