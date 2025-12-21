<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1NotificationMessage extends \Google\Model
{
  protected $findingType = Finding::class;
  protected $findingDataType = '';
  
  public $notificationConfigName;
  protected $resourceType = GoogleCloudSecuritycenterV1Resource::class;
  protected $resourceDataType = '';

  
  public function setFinding(Finding $finding)
  {
    $this->finding = $finding;
  }
  
  public function getFinding()
  {
    return $this->finding;
  }
  
  public function setNotificationConfigName($notificationConfigName)
  {
    $this->notificationConfigName = $notificationConfigName;
  }
  
  public function getNotificationConfigName()
  {
    return $this->notificationConfigName;
  }
  
  public function setResource(GoogleCloudSecuritycenterV1Resource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudSecuritycenterV1NotificationMessage::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1NotificationMessage');
