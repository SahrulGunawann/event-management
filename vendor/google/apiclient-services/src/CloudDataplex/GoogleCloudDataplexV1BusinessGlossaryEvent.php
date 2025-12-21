<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1BusinessGlossaryEvent extends \Google\Model
{
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_GLOSSARY_CREATE = 'GLOSSARY_CREATE';
  
  public const EVENT_TYPE_GLOSSARY_UPDATE = 'GLOSSARY_UPDATE';
  
  public const EVENT_TYPE_GLOSSARY_DELETE = 'GLOSSARY_DELETE';
  
  public const EVENT_TYPE_GLOSSARY_CATEGORY_CREATE = 'GLOSSARY_CATEGORY_CREATE';
  
  public const EVENT_TYPE_GLOSSARY_CATEGORY_UPDATE = 'GLOSSARY_CATEGORY_UPDATE';
  
  public const EVENT_TYPE_GLOSSARY_CATEGORY_DELETE = 'GLOSSARY_CATEGORY_DELETE';
  
  public const EVENT_TYPE_GLOSSARY_TERM_CREATE = 'GLOSSARY_TERM_CREATE';
  
  public const EVENT_TYPE_GLOSSARY_TERM_UPDATE = 'GLOSSARY_TERM_UPDATE';
  
  public const EVENT_TYPE_GLOSSARY_TERM_DELETE = 'GLOSSARY_TERM_DELETE';
  
  public $eventType;
  
  public $message;
  
  public $resource;

  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudDataplexV1BusinessGlossaryEvent::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1BusinessGlossaryEvent');
