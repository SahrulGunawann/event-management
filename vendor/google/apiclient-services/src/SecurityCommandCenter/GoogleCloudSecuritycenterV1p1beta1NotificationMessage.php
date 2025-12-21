<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1p1beta1NotificationMessage extends \Google\Model
{
  protected $findingType = GoogleCloudSecuritycenterV1p1beta1Finding::class;
  protected $findingDataType = '';
  
  public $notificationConfigName;
  protected $resourceType = GoogleCloudSecuritycenterV1p1beta1Resource::class;
  protected $resourceDataType = '';

  
  public function setFinding(GoogleCloudSecuritycenterV1p1beta1Finding $finding)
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
  
  public function setResource(GoogleCloudSecuritycenterV1p1beta1Resource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudSecuritycenterV1p1beta1NotificationMessage::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1p1beta1NotificationMessage');
