<?php


namespace Google\Service\DisplayVideo;

class ExitEvent extends \Google\Model
{
  
  public const TYPE_EXIT_EVENT_TYPE_UNSPECIFIED = 'EXIT_EVENT_TYPE_UNSPECIFIED';
  
  public const TYPE_EXIT_EVENT_TYPE_DEFAULT = 'EXIT_EVENT_TYPE_DEFAULT';
  
  public const TYPE_EXIT_EVENT_TYPE_BACKUP = 'EXIT_EVENT_TYPE_BACKUP';
  
  public $name;
  
  public $reportingName;
  
  public $type;
  
  public $url;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReportingName($reportingName)
  {
    $this->reportingName = $reportingName;
  }
  
  public function getReportingName()
  {
    return $this->reportingName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ExitEvent::class, 'Google_Service_DisplayVideo_ExitEvent');
