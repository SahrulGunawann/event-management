<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ObservabilityInstanceConfig extends \Google\Model
{
  
  public $enabled;
  
  public $maxQueryStringLength;
  
  public $preserveComments;
  
  public $queryPlansPerMinute;
  
  public $recordApplicationTags;
  
  public $trackActiveQueries;
  
  public $trackWaitEventTypes;
  
  public $trackWaitEvents;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setMaxQueryStringLength($maxQueryStringLength)
  {
    $this->maxQueryStringLength = $maxQueryStringLength;
  }
  
  public function getMaxQueryStringLength()
  {
    return $this->maxQueryStringLength;
  }
  
  public function setPreserveComments($preserveComments)
  {
    $this->preserveComments = $preserveComments;
  }
  
  public function getPreserveComments()
  {
    return $this->preserveComments;
  }
  
  public function setQueryPlansPerMinute($queryPlansPerMinute)
  {
    $this->queryPlansPerMinute = $queryPlansPerMinute;
  }
  
  public function getQueryPlansPerMinute()
  {
    return $this->queryPlansPerMinute;
  }
  
  public function setRecordApplicationTags($recordApplicationTags)
  {
    $this->recordApplicationTags = $recordApplicationTags;
  }
  
  public function getRecordApplicationTags()
  {
    return $this->recordApplicationTags;
  }
  
  public function setTrackActiveQueries($trackActiveQueries)
  {
    $this->trackActiveQueries = $trackActiveQueries;
  }
  
  public function getTrackActiveQueries()
  {
    return $this->trackActiveQueries;
  }
  
  public function setTrackWaitEventTypes($trackWaitEventTypes)
  {
    $this->trackWaitEventTypes = $trackWaitEventTypes;
  }
  
  public function getTrackWaitEventTypes()
  {
    return $this->trackWaitEventTypes;
  }
  
  public function setTrackWaitEvents($trackWaitEvents)
  {
    $this->trackWaitEvents = $trackWaitEvents;
  }
  
  public function getTrackWaitEvents()
  {
    return $this->trackWaitEvents;
  }
}


class_alias(ObservabilityInstanceConfig::class, 'Google_Service_CloudAlloyDBAdmin_ObservabilityInstanceConfig');
