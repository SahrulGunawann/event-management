<?php


namespace Google\Service\Dfareporting;

class Element extends \Google\Collection
{
  protected $collection_key = 'feedFields';
  
  public $activeFieldId;
  protected $createInfoType = LastModifiedInfo::class;
  protected $createInfoDataType = '';
  
  public $defaultFieldId;
  
  public $elementName;
  
  public $endTimestampFieldId;
  
  public $externalIdFieldId;
  protected $feedFieldsType = FeedField::class;
  protected $feedFieldsDataType = 'array';
  
  public $isLocalTimestamp;
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  
  public $proximityTargetingFieldId;
  
  public $reportingLabelFieldId;
  
  public $startTimestampFieldId;

  
  public function setActiveFieldId($activeFieldId)
  {
    $this->activeFieldId = $activeFieldId;
  }
  
  public function getActiveFieldId()
  {
    return $this->activeFieldId;
  }
  
  public function setCreateInfo(LastModifiedInfo $createInfo)
  {
    $this->createInfo = $createInfo;
  }
  
  public function getCreateInfo()
  {
    return $this->createInfo;
  }
  
  public function setDefaultFieldId($defaultFieldId)
  {
    $this->defaultFieldId = $defaultFieldId;
  }
  
  public function getDefaultFieldId()
  {
    return $this->defaultFieldId;
  }
  
  public function setElementName($elementName)
  {
    $this->elementName = $elementName;
  }
  
  public function getElementName()
  {
    return $this->elementName;
  }
  
  public function setEndTimestampFieldId($endTimestampFieldId)
  {
    $this->endTimestampFieldId = $endTimestampFieldId;
  }
  
  public function getEndTimestampFieldId()
  {
    return $this->endTimestampFieldId;
  }
  
  public function setExternalIdFieldId($externalIdFieldId)
  {
    $this->externalIdFieldId = $externalIdFieldId;
  }
  
  public function getExternalIdFieldId()
  {
    return $this->externalIdFieldId;
  }
  
  public function setFeedFields($feedFields)
  {
    $this->feedFields = $feedFields;
  }
  
  public function getFeedFields()
  {
    return $this->feedFields;
  }
  
  public function setIsLocalTimestamp($isLocalTimestamp)
  {
    $this->isLocalTimestamp = $isLocalTimestamp;
  }
  
  public function getIsLocalTimestamp()
  {
    return $this->isLocalTimestamp;
  }
  
  public function setLastModifiedInfo(LastModifiedInfo $lastModifiedInfo)
  {
    $this->lastModifiedInfo = $lastModifiedInfo;
  }
  
  public function getLastModifiedInfo()
  {
    return $this->lastModifiedInfo;
  }
  
  public function setProximityTargetingFieldId($proximityTargetingFieldId)
  {
    $this->proximityTargetingFieldId = $proximityTargetingFieldId;
  }
  
  public function getProximityTargetingFieldId()
  {
    return $this->proximityTargetingFieldId;
  }
  
  public function setReportingLabelFieldId($reportingLabelFieldId)
  {
    $this->reportingLabelFieldId = $reportingLabelFieldId;
  }
  
  public function getReportingLabelFieldId()
  {
    return $this->reportingLabelFieldId;
  }
  
  public function setStartTimestampFieldId($startTimestampFieldId)
  {
    $this->startTimestampFieldId = $startTimestampFieldId;
  }
  
  public function getStartTimestampFieldId()
  {
    return $this->startTimestampFieldId;
  }
}


class_alias(Element::class, 'Google_Service_Dfareporting_Element');
