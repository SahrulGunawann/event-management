<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1Notification extends \Google\Collection
{
  
  public const NOTIFICATION_TYPE_NOTIFICATION_TYPE_UNSPECIFIED = 'NOTIFICATION_TYPE_UNSPECIFIED';
  
  public const NOTIFICATION_TYPE_NOTIFICATION_TYPE_SECURITY_PRIVACY_ADVISORY = 'NOTIFICATION_TYPE_SECURITY_PRIVACY_ADVISORY';
  
  public const NOTIFICATION_TYPE_NOTIFICATION_TYPE_SENSITIVE_ACTIONS = 'NOTIFICATION_TYPE_SENSITIVE_ACTIONS';
  
  public const NOTIFICATION_TYPE_NOTIFICATION_TYPE_SECURITY_MSA = 'NOTIFICATION_TYPE_SECURITY_MSA';
  
  public const NOTIFICATION_TYPE_NOTIFICATION_TYPE_THREAT_HORIZONS = 'NOTIFICATION_TYPE_THREAT_HORIZONS';
  protected $collection_key = 'messages';
  
  public $createTime;
  protected $messagesType = GoogleCloudAdvisorynotificationsV1Message::class;
  protected $messagesDataType = 'array';
  
  public $name;
  
  public $notificationType;
  protected $subjectType = GoogleCloudAdvisorynotificationsV1Subject::class;
  protected $subjectDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationType($notificationType)
  {
    $this->notificationType = $notificationType;
  }
  
  public function getNotificationType()
  {
    return $this->notificationType;
  }
  
  public function setSubject(GoogleCloudAdvisorynotificationsV1Subject $subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
}


class_alias(GoogleCloudAdvisorynotificationsV1Notification::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1Notification');
