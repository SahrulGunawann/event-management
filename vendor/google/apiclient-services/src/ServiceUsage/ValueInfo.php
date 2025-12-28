<?php


namespace Google\Service\ServiceUsage;

class ValueInfo extends \Google\Model
{
  protected $groupValueType = GroupValue::class;
  protected $groupValueDataType = '';
  
  public $learnmoreLink;
  protected $serviceValueType = ServiceValue::class;
  protected $serviceValueDataType = '';
  
  public $summary;
  
  public $title;

  
  public function setGroupValue(GroupValue $groupValue)
  {
    $this->groupValue = $groupValue;
  }
  
  public function getGroupValue()
  {
    return $this->groupValue;
  }
  
  public function setLearnmoreLink($learnmoreLink)
  {
    $this->learnmoreLink = $learnmoreLink;
  }
  
  public function getLearnmoreLink()
  {
    return $this->learnmoreLink;
  }
  
  public function setServiceValue(ServiceValue $serviceValue)
  {
    $this->serviceValue = $serviceValue;
  }
  
  public function getServiceValue()
  {
    return $this->serviceValue;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(ValueInfo::class, 'Google_Service_ServiceUsage_ValueInfo');
