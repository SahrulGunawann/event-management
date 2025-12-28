<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteGsuiteIntegrationMetadata extends \Google\Collection
{
  protected $collection_key = 'indexableTexts';
  protected $activityFeedDataType = AppsDynamiteSharedActivityFeedAnnotationData::class;
  protected $activityFeedDataDataType = '';
  protected $assistantDataType = AppsDynamiteSharedAssistantAnnotationData::class;
  protected $assistantDataDataType = '';
  protected $calendarEventDataType = AppsDynamiteSharedCalendarEventAnnotationData::class;
  protected $calendarEventDataDataType = '';
  protected $callDataType = AppsDynamiteSharedCallAnnotationData::class;
  protected $callDataDataType = '';
  
  public $clientType;
  
  public $indexableTexts;
  protected $tasksDataType = AppsDynamiteSharedTasksAnnotationData::class;
  protected $tasksDataDataType = '';

  
  public function setActivityFeedData(AppsDynamiteSharedActivityFeedAnnotationData $activityFeedData)
  {
    $this->activityFeedData = $activityFeedData;
  }
  
  public function getActivityFeedData()
  {
    return $this->activityFeedData;
  }
  
  public function setAssistantData(AppsDynamiteSharedAssistantAnnotationData $assistantData)
  {
    $this->assistantData = $assistantData;
  }
  
  public function getAssistantData()
  {
    return $this->assistantData;
  }
  
  public function setCalendarEventData(AppsDynamiteSharedCalendarEventAnnotationData $calendarEventData)
  {
    $this->calendarEventData = $calendarEventData;
  }
  
  public function getCalendarEventData()
  {
    return $this->calendarEventData;
  }
  
  public function setCallData(AppsDynamiteSharedCallAnnotationData $callData)
  {
    $this->callData = $callData;
  }
  
  public function getCallData()
  {
    return $this->callData;
  }
  
  public function setClientType($clientType)
  {
    $this->clientType = $clientType;
  }
  
  public function getClientType()
  {
    return $this->clientType;
  }
  
  public function setIndexableTexts($indexableTexts)
  {
    $this->indexableTexts = $indexableTexts;
  }
  
  public function getIndexableTexts()
  {
    return $this->indexableTexts;
  }
  
  public function setTasksData(AppsDynamiteSharedTasksAnnotationData $tasksData)
  {
    $this->tasksData = $tasksData;
  }
  
  public function getTasksData()
  {
    return $this->tasksData;
  }
}


class_alias(AppsDynamiteGsuiteIntegrationMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteGsuiteIntegrationMetadata');
