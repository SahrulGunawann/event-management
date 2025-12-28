<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2NotificationMessage extends \Google\Model
{
  protected $findingType = GoogleCloudSecuritycenterV2Finding::class;
  protected $findingDataType = '';
  
  public $notificationConfigName;
  protected $resourceType = GoogleCloudSecuritycenterV2Resource::class;
  protected $resourceDataType = '';

  
  public function setFinding(GoogleCloudSecuritycenterV2Finding $finding)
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
  
  public function setResource(GoogleCloudSecuritycenterV2Resource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudSecuritycenterV2NotificationMessage::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2NotificationMessage');
