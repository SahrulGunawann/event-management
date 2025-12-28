<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoBuganizerNotification extends \Google\Model
{
  
  public $assigneeEmailAddress;
  
  public $componentId;
  
  public $templateId;
  
  public $title;

  
  public function setAssigneeEmailAddress($assigneeEmailAddress)
  {
    $this->assigneeEmailAddress = $assigneeEmailAddress;
  }
  
  public function getAssigneeEmailAddress()
  {
    return $this->assigneeEmailAddress;
  }
  
  public function setComponentId($componentId)
  {
    $this->componentId = $componentId;
  }
  
  public function getComponentId()
  {
    return $this->componentId;
  }
  
  public function setTemplateId($templateId)
  {
    $this->templateId = $templateId;
  }
  
  public function getTemplateId()
  {
    return $this->templateId;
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


class_alias(EnterpriseCrmEventbusProtoBuganizerNotification::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoBuganizerNotification');
